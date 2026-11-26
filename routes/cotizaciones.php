<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SistemaController;
use App\Http\Controllers\Cotizaciones\CotizacionController;
use App\Http\Controllers\Cotizaciones\CotizacionProductoController;
use App\Http\Controllers\Cotizaciones\CotizacionServicioController;
use App\Http\Controllers\Cotizaciones\{
    CatTarifaController,
    CatClienteController,
    CatCategoriaController,
    CatFactorProduccionSolarController,
    CatProductosController,
    CatTarifaInformacionDacController,
    CatProductoInicialController,
    CatTarifaFueraVeranoController,
    CatTarifaVeranoController,
    CatTarifaDetalleController,
    CatServicioController
};
use App\Models\Cotizaciones\{
    Tarifa,
    Cliente,
    TipoRecibo
};

// Modulo de Cotizaciones
Route::middleware(['auth'])->group(function () {
    // Vista principal de crear cotización
    Route::get('/crear_cotizacion', function () {
        $tarifas = Tarifa::all();
        $clientes = Cliente::all();
        $recibos = TipoRecibo::all();
        // Crear las urls para los documentos del sistema
        $terminos = SistemaController::generarUrlDocumentoPdf('terminos_condiciones');
        $privacidad = SistemaController::generarUrlDocumentoPdf('aviso_privacidad');

        return view('cotizacion.crear_cotizacion', compact('tarifas', 'clientes', 'terminos', 'privacidad', 'recibos'));
    })->name('crear_cotizacion');
    // Catálogos
    Route::resource('/Cotizaciones/Catalogo/Tarifa', CatTarifaController::class)->names('cot_cat_tarifas')->except(['show']);
    Route::get('/Cotizaciones/Catalogo/Tarifa/Detalles_Pdf_Residencial/{tarifa}', [CatTarifaController::class, 'mostrarDetallesPdfResidencial'])->name('cot_cat_tarifas.mostrarDetallesPdfResidencial');
    Route::post('/Cotizaciones/Catalogo/Tarifa/Detalles_Pdf_Residencial/{tarifa}', [CatTarifaController::class, 'actualizarDetallesPdfResidencial'])->name('cot_cat_tarifas.actualizarDetallesPdfResidencial');
    Route::get('/Cotizaciones/Catalogo/Tarifa/Detalles_Pdf_Empresarial/{tarifa}', [CatTarifaController::class, 'mostrarDetallesPdfEmpresarial'])->name('cot_cat_tarifas.mostrarDetallesPdfEmpresarial');
    Route::post('/Cotizaciones/Catalogo/Tarifa/Detalles_Pdf_Empresarial/{tarifa}', [CatTarifaController::class, 'actualizarDetallesPdfEmpresarial'])->name('cot_cat_tarifas.actualizarDetallesPdfEmpresarial');

    Route::get('/Cotizaciones/Catalogo/Clientes/{Cliente}/instalacion-prevista', [CatClienteController::class, 'mostrarInstalacionPrevista'])->name('cot_cat_clientes.instalacion_prevista');
    Route::resource('/Cotizaciones/Catalogo/Clientes', CatClienteController::class)->names('cot_cat_clientes');
    Route::get('/Cotizaciones/Catalogo/Servicios/{Servicio}/imagen', [CatServicioController::class, 'mostrarImagen'])->name('cot_cat_servicios.imagen');
    Route::resource('/Cotizaciones/Catalogo/Servicios', CatServicioController::class)
        ->names('cot_cat_servicios')
        ->parameters(['Servicios' => 'Servicio'])
        ->only(['index', 'edit', 'update']);
    Route::resource('/Cotizaciones/Catalogo/Categoría', CatCategoriaController::class)->names('cot_cat_categorias');
    Route::resource('/Cotizaciones/Catalogo/Productos', CatProductosController::class)->names('cot_cat_productos');
    Route::resource('/Cotizaciones/Catalogo/ProductosIniciales', CatProductoInicialController::class)->names('cot_cat_productos_iniciales');
    // Configuración de tarifas
    Route::get('/Cotizaciones/Catalogo/TarifaFueraVerano/inicio/{tarifa}', [CatTarifaFueraVeranoController::class, 'index'])->name('cot_cat_tarifa_fuera_verano.index');
    Route::resource('/Cotizaciones/Catalogo/TarifaFueraVerano', CatTarifaFueraVeranoController::class)->names('cot_cat_tarifa_fuera_verano')->except(['index', 'show']);

    Route::get('/Cotizaciones/Catalogo/TarifaVerano/inicio/{tarifa}', [CatTarifaVeranoController::class, 'index'])->name('cot_cat_tarifa_verano.index');
    Route::resource('/Cotizaciones/Catalogo/TarifaVerano', CatTarifaVeranoController::class)->names('cot_cat_tarifa_verano')->except(['index', 'show']);

    Route::get('/Cotizaciones/Catalogo/TarifaDetalles/inicio/{tarifa}', [CatTarifaDetalleController::class, 'index'])->name('cot_cat_tarifa_detalles.index');
    Route::resource('/Cotizaciones/Catalogo/TarifaDetalles', CatTarifaDetalleController::class)->names('cot_cat_tarifa_detalles')->except(['index', 'show']);

    Route::get('/Cotizaciones/Catalogo/TarifaInformacionDac/inicio/{tarifa}', [CatTarifaInformacionDacController::class, 'index'])->name('cot_cat_tarifa_informacion_dac.index');
    Route::resource('/Cotizaciones/Catalogo/TarifaInformacionDac', CatTarifaInformacionDacController::class)->names('cot_cat_tarifa_informacion_dac')->except(['index', 'show']);
    // Selección de paneles e inversores
    Route::get('/Cotizaciones/Seleccionar_Panel', [CotizacionController::class, 'seleccionarPanel'])->name('cot_seleccionar_panel');
    Route::post('/Cotizaciones/Seleccionar_Panel', [CotizacionController::class, 'registrarPanel'])->name('cot_registrar_panel');
    Route::get('/Cotizaciones/Seleccionar_Inversor', [CotizacionController::class, 'seleccionarInversor'])->name('cot_seleccionar_inversor');
    Route::post('/Cotizaciones/Seleccionar_Inversor', [CotizacionController::class, 'registrarInversor'])->name('cot_registrar_inversor');
    // pantalla principal de Cotizaciones
    Route::resource('/Cotizaciones', CotizacionController::class)->names('cotizaciones')->only(['index', 'store']);
    // Acciones extra (rutas estáticas antes del comodín {Cotizacion})
    Route::resource('/Cotizaciones/Editar_Cotizacion/Productos', CotizacionProductoController::class)->names('cot_productos');
    Route::post('/Cotizaciones/Editar_Cotizacion/Productos/Recalcular', [CotizacionProductoController::class, 'recalcularPanelesInversores'])->name('cot_productos.recalcular');
    Route::resource('/Cotizaciones/Editar_Cotizacion/Servicios', CotizacionServicioController::class)
        ->names('cot_servicios')
        ->parameters(['Servicios' => 'CotizacionServicio'])
        ->only(['index', 'store', 'destroy']);
    Route::get('/Cotizaciones/Editar_Cotizacion/{Cotizacion}', [CotizacionController::class, 'editarCotizacion'])->name('cotizaciones.editarCotizacion');
    Route::get('/Cotizaciones/Finalizar_Cotizacion/{Cotizacion}', [CotizacionController::class, 'finalizarCotizacion'])->name('cotizaciones.finalizarCotizacion');
    Route::get('/Cotizaciones/Enviar_Correo_Cotizacion/{Cotizacion}', [CotizacionController::class, 'enviarCorreoCotizacion'])->name('cotizaciones.enviarCorreoCotizacion');
    Route::get('/Cotizaciones/Descargar_Pdf_Cotizacion/{Cotizacion}', [CotizacionController::class, 'descargarPdfCotizacion'])->name('cotizaciones.descargarPdfCotizacion');
    // Ver detalles de producto
    Route::get('/Cotizaciones/Ver_Producto_Detalles/{Producto}', [CotizacionController::class, 'verProductoDetalles'])->name('cotizaciones.verProductoDetalles');

    Route::resource('/Cotizaciones/Catalogo/FactorProduccionSolar', CatFactorProduccionSolarController::class)->names('cot_cat_factor_produccion_solar');

    Route::get('/dev/cotizacion/{cotizacion}/pdf', [CotizacionController::class, 'vistaPreviaPdf'])->name('dev.vista_previa_pdf');
});
