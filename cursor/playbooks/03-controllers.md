# Playbook 03 — Controllers

## Objetivo

Homologar controladores delgados que solo orquestan HTTP: Request → Service → Resource / View / JSON.

## Ubicación y namespace

```
app/Http/Controllers/{Modulo}/{Prefijo?}{Entidad}Controller.php
Namespace: App\Http\Controllers\{Modulo}
```

Ejemplos:

- `CatCategoriaController` — catálogo HTML + JSON.
- `CotizacionController` — flujo de negocio.

Extiende siempre `App\Http\Controllers\Controller` para reutilizar mensajes genéricos (`$this->msg_create`, `$this->msg_error`, …).

## Responsabilidad

| Sí | No |
|----|----|
| Type-hint Form Request + Service | `Validator::make` inline |
| `$request->validated()` hacia el Service | Lógica de negocio / cálculos |
| `Resource::collection` / `new Resource` | Generar PDF, gráficas o mail embebidos |
| Views Blade / redirects | Acceso directo pesado a Eloquent (salvo binding) |
| try/catch traduciendo Exception → JSON 400 | Duplicar mensajes hardcodeados |

## Patrones HTTP del proyecto

### Index dual (HTML + JSON)

```php
public function index(Request $request): View|JsonResponse
{
    if ($request->expectsJson()) {
        $data = $this->categoriaService->listar(
            $request->tipo_producto_id,
            $request->categoria
        );

        return response()->json(['data' => CategoriaResource::collection($data)]);
    }

    $tipos = $this->categoriaService->tiposProducto();

    return view('cotizacion.catalogos.categorias.index', compact('tipos'));
}
```

### Store / Update / Destroy (JSON)

```php
public function store(StoreCategoriaRequest $request): JsonResponse
{
    try {
        $this->categoriaService->crear($request->validated());

        return response()->json(['message' => $this->msg_create]);
    } catch (\Exception $error) {
        return response()->json([
            'message' => $this->msg_error,
            'details' => $error->getMessage(),
        ], 400);
    }
}
```

Usar mensajes del base:

| Propiedad | Uso |
|-----------|-----|
| `$this->msg_create` | Alta OK |
| `$this->msg_update` | Update OK |
| `$this->msg_delete` | Delete OK |
| `$this->msg_success` | Operación genérica OK |
| `$this->msg_error` | Fallo de negocio |
| `$this->msg_error_data` | Fallo de datos (Requests) |

### Route model binding

Respetar el nombre del parámetro de ruta del proyecto (puede incluir acentos, ej. `Categoría`). Tipar el Model correspondiente.

```php
public function edit(Categoria $Categoría): View
```

## Plantilla homologada

```php
<?php

namespace App\Http\Controllers\{Modulo};

use App\Http\Controllers\Controller;
use App\Http\Requests\{Modulo}\Store{Entidad}Request;
use App\Http\Requests\{Modulo}\Update{Entidad}Request;
use App\Http\Resources\{Modulo}\{Entidad}Resource;
use App\Models\{Modulo}\{Entidad};
use App\Services\{Modulo}\{Entidad}Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Orquesta el HTTP de {dominio}.
 *
 * Delega lógica a {Entidad}Service; usa {Entidad}Resource en JSON.
 */
class {Prefijo}{Entidad}Controller extends Controller
{
    /**
     * Inyecta el servicio de {dominio}.
     *
     * @param {Entidad}Service ${entidad}Service Servicio de negocio.
     */
    public function __construct(
        protected {Entidad}Service ${entidad}Service
    ) {}

    /**
     * Lista registros o muestra el índice.
     *
     * @param Request $request Filtros y expectsJson.
     * @return View|JsonResponse
     */
    public function index(Request $request): View|JsonResponse
    {
        // ...
    }

    /**
     * Registra un nuevo recurso.
     *
     * @param Store{Entidad}Request $request Datos validados.
     * @return JsonResponse Mensaje de creación o error.
     */
    public function store(Store{Entidad}Request $request): JsonResponse
    {
        try {
            $this->{entidad}Service->crear($request->validated());

            return response()->json(['message' => $this->msg_create]);
        } catch (\Exception $error) {
            return response()->json([
                'message' => $this->msg_error,
                'details' => $error->getMessage(),
            ], 400);
        }
    }
}
```

## Checklist

- [ ] Vive bajo `Controllers/{Modulo}/`.
- [ ] Extiende `Controller` base.
- [ ] Service inyectado; sin `new Service`.
- [ ] Validación vía Form Request, no inline.
- [ ] JSON vía Resource cuando hay shape de datos.
- [ ] try/catch en mutaciones JSON con `msg_*`.
- [ ] PHPDoc clase + métodos públicos (playbook 01).
- [ ] Sin lógica de PDF/mail/cálculo embebida.

## Referencia

- `app/Http/Controllers/Cotizaciones/CatCategoriaController.php`
- `app/Http/Controllers/Cotizaciones/CotizacionController.php`
- `app/Http/Controllers/Controller.php`
