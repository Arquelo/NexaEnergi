# IA Rules — Organización modular (AllElectric Laravel)

Reglas para agentes y desarrolladores al crear o modificar código del módulo de Cotizaciones y, por extensión, del resto del proyecto.

## Principio

El controlador solo orquesta HTTP (request → service → resource/response).  
La lógica de negocio, validación y transformación de datos viven en capas separadas y modulares por dominio.

```
Controller → Requests → Services → Models
Controller → Resources (respuesta JSON / vistas)
```

## Estructura de carpetas

```
app/
├── Services/{Modulo}/
│   └── *Service.php
├── Http/
│   ├── Controllers/{Modulo}/
│   │   └── *Controller.php
│   ├── Requests/{Modulo}/
│   │   └── *Request.php
│   └── Resources/{Modulo}/
│       └── *Resource.php
└── Models/{Modulo}/
    └── *.php
```

Ejemplo actual (`Cotizaciones`):

```
app/
├── Services/Cotizaciones/
│   ├── CotizacionService.php
│   ├── CotizacionProductoService.php
│   ├── CotizacionCalculoService.php
│   ├── CotizacionPdfService.php
│   ├── CotizacionGraficaService.php
│   ├── CotizacionMailService.php
│   ├── TarifaService.php
│   ├── TarifaDetalleService.php
│   ├── TarifaFueraVeranoService.php
│   ├── TarifaInformacionDacService.php
│   ├── TarifaVeranoService.php
│   ├── ClienteService.php
│   ├── CategoriaService.php
│   ├── FactorProduccionSolarService.php
│   ├── ProductoService.php
│   └── ProductoInicialService.php
├── Http/
│   ├── Controllers/Cotizaciones/
│   ├── Requests/Cotizaciones/
│   │   ├── Store*|Update*|Registrar*Request.php  (por entidad del módulo)
│   └── Resources/Cotizaciones/
│       ├── *Resource.php  (Cliente, Categoria, Productos, Tarifas, Factores, …)
│       └── ...
└── Models/Cotizaciones/
```

**Convenio:** Services van en `app/Services/` (no bajo `Http`). Requests y Resources sí viven bajo `app/Http/`.

## Capas

### Controllers (`app/Http/Controllers/{Modulo}/`)

- Delgados: sin `Validator::make` inline, sin lógica de negocio pesada, sin generación de PDF/gráficas/correo embebida.
- Type-hint de Form Requests y Services (constructor o método).
- Usar `$request->validated()`.
- Devolver JSON, redirects o views; transformar colecciones con Resources existentes.
- Mantener mensajes genéricos del `Controller` base (`$this->msg_success`, `$this->msg_error`, etc.).

```php
public function store(StoreCotizacionRequest $request)
{
    $cotizacion = $this->cotizacionService->crear($request->validated());
    return response()->json([
        'message' => $this->msg_success,
        'id' => $cotizacion->id,
        'next' => route('cot_seleccionar_panel'),
    ]);
}
```

### Form Requests (`app/Http/Requests/{Modulo}/`)

- Una clase por acción o reglas compartidas (`Store*`, `Update*`, `Registrar*`).
- `authorize()` normalmente `true` salvo permisos específicos.
- **Obligatorio:** sobrescribir `failedValidation()` para devolver el shape del proyecto (`message` + `details`, status `400`), no el 422 por defecto de Laravel.

```php
protected function failedValidation(Validator $validator): void
{
    throw new HttpResponseException(response()->json([
        'message' => 'Error al procesar los datos',
        'details' => implode('<br>', $validator->errors()->all()),
    ], 400));
}
```

### Services (`app/Services/{Modulo}/`)

- Lógica de negocio sin HTTP (sin `response()->json`, sin redirects).
- Separar por responsabilidad; no un god-service:
  - flujo/CRUD del dominio (`CotizacionService`, `CotizacionProductoService`)
  - cálculos de negocio (`CotizacionCalculoService`)
  - catálogos (`ClienteService`, `CategoriaService`, `ProductoService`, `ProductoInicialService`, `FactorProduccionSolarService`, `TarifaService` y relacionados)
  - PDF (`CotizacionPdfService`)
  - gráficas QuickChart (`CotizacionGraficaService`)
  - correo (`CotizacionMailService`)
- Errores de negocio: lanzar `RuntimeException` / `Exception` clara; el controlador traduce a JSON.
- Pueden usar Models y otros Services; pueden llamar helpers estáticos existentes si aún no se refactorizan.
- Namespace: `App\Services\{Modulo}`.

### Resources (`app/Http/Resources/{Modulo}/`)

- Transformación de modelos/colecciones para JSON o datos de vista.
- Reutilizar los existentes; no duplicar formatos en el controlador.
- No usar Resources para armar el payload interno del PDF si ya se usan arrays/Eloquent (el PDF puede recibir arrays).

### Models (`app/Models/{Modulo}/`)

- Persistencia, relaciones, casts, `booted`, scopes y helpers ligados al registro (ej. `subirArchivo`, `calcularPrecio`, totales simples de líneas).
- **No** concentrar reglas de negocio pesadas (dimensionamiento, ROI, gráficas, registro/sincronización de líneas, lecturas de factores de cálculo): van en Services del módulo.
- Documentar clase y métodos públicos con PHPDoc (misma estructura que Controllers/Services).
- Referencias slim: modelos en `app/Models/Cotizaciones/*` y `User` (Auth); sin lógica pesada en Eloquent.

## Nombres

| Tipo | Patrón | Ejemplo |
|------|--------|---------|
| Service | `{Entidad}{Responsabilidad?}Service` | `CotizacionPdfService` |
| Request | `{Acción}{Entidad}Request` | `StoreCotizacionRequest` |
| Resource | `{Entidad/Uso}Resource` | `SeleccionarProductoResource` |
| Controller | `{Entidad}Controller` | `CotizacionController` |

## Al agregar un nuevo endpoint en Cotizaciones

1. Reglas → `app/Http/Requests/Cotizaciones/`.
2. Lógica → método en un Service existente o Service nuevo si la responsabilidad es distinta.
3. Salida JSON → Resource en `app/Http/Resources/Cotizaciones/` si aplica.
4. Controller → solo orquestación HTTP.
5. Documentar clase y métodos con PHPDoc (ver sección siguiente).

## Documentación PHPDoc (obligatoria)

Toda clase y método público de Controllers, Services, Requests y Resources debe documentarse en PHPDoc con esta estructura:

1. **Resumen** — una línea corta del qué hace.
2. **Descripción** — uno o más renglones con el detalle del comportamiento (flujo, validaciones, side effects relevantes).
3. **`@param`** — cada argumento que recibe (tipo + nombre + descripción). Omitir solo si no hay parámetros.
4. **`@return`** — tipo(s) y descripción de la salida. Omitir solo en constructores/`void` sin valor útil; si es `void`, indicarlo.

También documentar la clase con resumen + descripción del rol en el módulo.

Ejemplo:

```php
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
```

**Referencia:** `app/Http/Controllers/Cotizaciones/CotizacionController.php`.

Al crear o modificar métodos, actualizar el PHPDoc en el mismo cambio. No dejar métodos públicos sin documentar.

## Fuera de alcance / no hacer sin pedirlo

- Meter Services dentro de `app/Http/Services/`.
- Dejar validación `Validator::make` dentro del controlador.
- Duplicar lógica PDF/gráficas/correo en el controlador.
- Cambiar contratos JSON del frontend o rutas sin solicitud explícita.
- Refactorizar otros controladores (`CatCliente`, `CotizacionProducto`, etc.) sin pedirlo: seguir este mismo patrón cuando se toquen.

## Referencia implementada

Patrón de referencia: `CotizacionController` + `Services/Cotizaciones/*` (incl. `CotizacionCalculoService`) + `Requests/Cotizaciones/*` + `Resources/Cotizaciones/*` + modelo `Cotizacion` delgado.
