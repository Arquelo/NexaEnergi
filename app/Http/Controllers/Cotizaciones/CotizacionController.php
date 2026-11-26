<?php

namespace App\Http\Controllers\Cotizaciones;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cotizaciones\RegistrarProductoCotizacionRequest;
use App\Http\Requests\Cotizaciones\StoreCotizacionRequest;
use App\Http\Resources\Cotizaciones\CotizacionProductosResource;
use App\Http\Resources\Cotizaciones\EditarCotizacionResource;
use App\Http\Resources\Cotizaciones\SeleccionarProductoResource;
use App\Models\Cotizaciones\Cotizacion;
use App\Models\Cotizaciones\Producto;
use App\Services\Cotizaciones\CotizacionMailService;
use App\Services\Cotizaciones\CotizacionPdfService;
use App\Services\Cotizaciones\CotizacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Orquesta el flujo HTTP de cotizaciones.
 *
 * Delega la lógica de negocio a Services, la validación a Form Requests
 * y la transformación de datos a Resources del módulo Cotizaciones.
 */
class CotizacionController extends Controller
{
    /**
     * Inyecta los servicios del módulo de cotizaciones.
     *
     * Recibe las dependencias necesarias para gestionar el flujo de cotización,
     * la generación de PDF y el envío de correo, manteniendo el controlador delgado.
     *
     * @param CotizacionService $cotizacionService Servicio de flujo y negocio de cotizaciones.
     * @param CotizacionPdfService $pdfService Servicio de generación y vista previa de PDF.
     * @param CotizacionMailService $mailService Servicio de envío de correo con PDF.
     */
    public function __construct(
        protected CotizacionService $cotizacionService,
        protected CotizacionPdfService $pdfService,
        protected CotizacionMailService $mailService
    ) {}

    /**
     * Muestra la gestión de la cotización activa o su listado JSON.
     *
     * Si no hay cotización en sesión, redirige a crear cotización. Si la petición
     * espera JSON, devuelve los productos ordenados por jerarquía; en caso contrario
     * renderiza la vista de gestión con totales calculados.
     *
     * @param Request $request Petición HTTP; si espera JSON, responde con productos.
     * @return View|JsonResponse|RedirectResponse Vista de gestión, JSON de productos o redirección.
     */
    public function index(Request $request): View|JsonResponse|RedirectResponse
    {
        $cotizacion = $this->cotizacionService->obtenerActiva();

        if (!$cotizacion) {
            return redirect('crear_cotizacion');
        }

        if ($request->expectsJson()) {
            $data = $this->cotizacionService->productosGestion($cotizacion->id);

            return response()->json(['data' => CotizacionProductosResource::collection($data)]);
        }

        $totales = $cotizacion->calcularTotales();

        return view('cotizacion.gestionar_cotizacion', compact('cotizacion', 'totales'));
    }

    /**
     * Crea una nueva cotización y la deja activa en sesión.
     *
     * Valida los datos con StoreCotizacionRequest, crea la cotización con productos
     * iniciales y responde con la ruta siguiente hacia la selección de panel.
     *
     * @param StoreCotizacionRequest $request Datos validados de cliente, tarifa, consumo, etc.
     * @return JsonResponse Mensaje de éxito con id y next, o error con details.
     */
    public function store(StoreCotizacionRequest $request): JsonResponse
    {
        try {
            $cotizacion = $this->cotizacionService->crear($request->validated());

            return response()->json([
                "message" => $this->msg_success,
                "id" => $cotizacion->id,
                "next" => route('cot_seleccionar_panel')
            ]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Muestra la pantalla de selección de panel solar.
     *
     * Obtiene la cotización activa y lista los productos tipo panel (tipo 1)
     * con precios y descuento del cliente para la vista de selección.
     *
     * @return View|RedirectResponse Vista de selección de panel o redirección si no hay sesión.
     */
    public function seleccionarPanel(): View|RedirectResponse
    {
        $cotizacion = $this->cotizacionService->obtenerActiva();

        if (!$cotizacion) {
            return redirect('crear_cotizacion');
        }

        $productos = SeleccionarProductoResource::collection(
            $this->cotizacionService->productosParaSeleccion($cotizacion, 1)
        );

        return view('cotizacion.seleccion_panel', compact('productos'));
    }

    /**
     * Registra el panel elegido en la cotización activa.
     *
     * Valida el producto_id, lo asocia como panel (tipo 1) a la cotización
     * en sesión y responde con la ruta hacia la selección de inversor.
     *
     * @param RegistrarProductoCotizacionRequest $request Contiene producto_id validado.
     * @return JsonResponse Ruta next al inversor, o error si no hay sesión / falla el registro.
     */
    public function registrarPanel(RegistrarProductoCotizacionRequest $request): JsonResponse
    {
        try {
            $cotizacion = $this->cotizacionService->obtenerActiva();

            if (!$cotizacion) {
                return response()->json([
                    'message' => $this->msg_error,
                    'details' => 'No existe una cotización activa en la sesión.'
                ], 500);
            }

            $this->cotizacionService->registrarPanel($cotizacion->id, $request->validated()['producto_id']);

            return response()->json([
                "next" => route('cot_seleccionar_inversor'),
            ]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Muestra la pantalla de selección de inversor.
     *
     * Obtiene la cotización activa y lista los productos tipo inversor (tipo 2)
     * con precios y descuento del cliente para la vista de selección.
     *
     * @return View|RedirectResponse Vista de selección de inversor o redirección si no hay sesión.
     */
    public function seleccionarInversor(): View|RedirectResponse
    {
        $cotizacion = $this->cotizacionService->obtenerActiva();

        if (!$cotizacion) {
            return redirect('crear_cotizacion');
        }

        $productos = SeleccionarProductoResource::collection(
            $this->cotizacionService->productosParaSeleccion($cotizacion, 2)
        );

        return view('cotizacion.seleccion_inversor', compact('productos'));
    }

    /**
     * Registra el inversor y recalcula paneles/productos relacionados.
     *
     * Valida el producto_id, lo registra como inversor (tipo 2), ejecuta el
     * recálculo de cantidades y sincroniza productos ligados a paneles.
     *
     * @param RegistrarProductoCotizacionRequest $request Contiene producto_id validado.
     * @return JsonResponse Ruta next al index de cotizaciones, o error si falla el proceso.
     */
    public function registrarInversor(RegistrarProductoCotizacionRequest $request): JsonResponse
    {
        try {
            $cotizacion = $this->cotizacionService->cotizacionParaInversor();

            if (!$cotizacion) {
                return response()->json([
                    'message' => $this->msg_error,
                    'details' => 'No existe una cotización activa en la sesión.'
                ], 500);
            }

            $this->cotizacionService->registrarInversor($cotizacion, $request->validated()['producto_id']);

            return response()->json(["next" => route('cotizaciones.index')]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Muestra el detalle de un producto para consulta en modal/componente.
     *
     * Transforma el modelo Producto con SeleccionarProductoResource y renderiza
     * la vista parcial de detalles. En error responde JSON.
     *
     * @param Producto $Producto Producto resuelto por route model binding.
     * @return View|JsonResponse Vista de detalles o JSON de error.
     */
    public function verProductoDetalles(Producto $Producto): View|JsonResponse
    {
        try {
            $Producto = (new SeleccionarProductoResource($Producto))->toArray(request());

            return view('cotizacion.componentes.ver_producto_detalles', compact('Producto'));
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Muestra o lista productos para editar la cotización.
     *
     * En JSON aplica filtros opcionales (producto, categoria_id) y devuelve
     * EditarCotizacionResource. En HTML carga categorías y la vista de edición.
     *
     * @param Request $request Puede incluir producto y categoria_id como filtros JSON.
     * @param Cotizacion $Cotizacion Cotización a editar (route model binding).
     * @return View|JsonResponse Vista de edición o JSON con productos filtrados.
     */
    public function editarCotizacion(Request $request, Cotizacion $Cotizacion): View|JsonResponse
    {
        if ($request->expectsJson()) {
            $data = $this->cotizacionService->productosEdicion(
                $request->producto,
                $request->categoria_id
            );

            return response()->json(['data' => EditarCotizacionResource::collection($data)]);
        }

        $categorias = $this->cotizacionService->categorias();

        return view('cotizacion.editar_cotizacion', compact('Cotizacion', 'categorias'));
    }

    /**
     * Finaliza la cotización y limpia la sesión activa.
     *
     * Actualiza el status_id a finalizado, elimina cotizacion_id de sesión
     * y responde con la ruta de retorno a crear cotización.
     *
     * @param Cotizacion $Cotizacion Cotización a finalizar.
     * @return JsonResponse Mensaje de éxito con next, o error con details.
     */
    public function finalizarCotizacion(Cotizacion $Cotizacion): JsonResponse
    {
        try {
            $this->cotizacionService->finalizar($Cotizacion);

            return response()->json(["message" => $this->msg_success, "next" => route('crear_cotizacion')]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Envía por correo el PDF de la cotización al destinatario configurado.
     *
     * Valida que exista pdf_path y el archivo físico; usa CotizacionMailService
     * para el envío. Distingue errores de negocio (RuntimeException) de fallos generales.
     *
     * @param Cotizacion $Cotizacion Cotización cuyo PDF se enviará.
     * @return JsonResponse Confirmación de envío o error con details.
     */
    public function enviarCorreoCotizacion(Cotizacion $Cotizacion): JsonResponse
    {
        try {
            $this->mailService->enviar($Cotizacion);

            return response()->json(["message" => "Correo enviado correctamente"]);
        } catch (RuntimeException $e) {
            return response()->json(["message" => $this->msg_error, "details" => $e->getMessage()], 500);
        } catch (\Exception $e) {
            return response()->json(["message" => "Error al enviar correo", "details" => $e->getMessage()], 500);
        }
    }

    /**
     * Genera el PDF de la cotización, lo guarda y devuelve su URL segura.
     *
     * Delega a CotizacionPdfService la construcción de datos, renderizado,
     * almacenamiento y actualización de pdf_path en la cotización.
     *
     * @param Cotizacion $Cotizacion Cotización a documentar en PDF.
     * @return JsonResponse Mensaje con url_pdf, o error con details.
     */
    public function descargarPdfCotizacion(Cotizacion $Cotizacion): JsonResponse
    {
        try {
            $urlSegura = $this->pdfService->generarYGuardar($Cotizacion);

            return response()->json([
                "message" => "PDF generado correctamente",
                "url_pdf" => $urlSegura
            ]);
        } catch (\Exception $error) {
            return response()->json(["message" => "Error al generar el PDF", "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Emite una vista previa del PDF sin persistirlo.
     *
     * Construye los mismos datos que la generación formal y hace stream
     * del PDF en el navegador. En error muestra el mensaje (dd).
     *
     * @param Cotizacion $Cotizacion Cotización a previsualizar.
     * @return Response|StreamedResponse Stream del PDF de vista previa.
     */
    public function vistaPreviaPdf(Cotizacion $Cotizacion): Response|StreamedResponse
    {
        try {
            return $this->pdfService->streamVistaPrevia($Cotizacion);
        } catch (\Exception $error) {
            dd($error->getMessage());
        }
    }
}
