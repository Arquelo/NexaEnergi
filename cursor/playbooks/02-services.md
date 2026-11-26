# Playbook 02 — Services

## Objetivo

Definir cómo se diseña, nombra, documenta y consume un Service en este proyecto.

## Ubicación y namespace

```
app/Services/{Modulo}/{Entidad}{Responsabilidad?}Service.php
Namespace: App\Services\{Modulo}
```

Ejemplo: `app/Services/Cotizaciones/CategoriaService.php` → `App\Services\Cotizaciones`.

## Responsabilidad

Un Service encapsula **lógica de negocio y orquestación de dominio** sin conocer HTTP.

| Sí | No |
|----|----|
| CRUD / consultas de dominio | `response()->json(...)` |
| Cálculos, PDF, mail, gráficas | Redirects / views |
| Validaciones de regla de negocio (post-request) | `Validator::make` de entrada HTTP |
| Usar Models y otros Services | Conocer el `Request` HTTP completo |
| Lanzar `RuntimeException` / `Exception` claras | Formatear errores JSON del API |

El controlador traduce excepciones a JSON usando los mensajes del `Controller` base.

## Separación por responsabilidad (anti god-service)

Dentro del mismo módulo, partir por rol:

| Tipo | Ejemplo | Contenido |
|------|---------|-----------|
| Catálogo / CRUD | `CategoriaService`, `ClienteService` | listar, crear, actualizar, eliminar |
| Flujo de dominio | `CotizacionService`, `CotizacionProductoService` | altas, sincronización, estado |
| Cálculo | `CotizacionCalculoService` | dimensionamiento, ROI, tarifas |
| Infra de salida | `CotizacionPdfService`, `CotizacionMailService`, `CotizacionGraficaService` | PDF, correo, QuickChart |

Crear un Service nuevo cuando la responsabilidad sea **distinta**, no solo porque el archivo creció un poco.

## Diseño de métodos

Convenciones de naming en español del dominio (como el código actual):

- `listar(...)`, `crear(...)`, `actualizar(...)`, `eliminar(...)`
- Métodos de apoyo: `tiposProducto()`, `subir...()`, etc.

Firmas tipadas; datos de entrada ya validados (arrays / modelos), no el Form Request entero salvo necesidad excepcional.

```php
public function crear(array $datos): Categoria
public function actualizar(Categoria $categoria, array $datos): void
public function eliminar(Categoria $categoria): void
```

Errores de negocio:

```php
if (!$categoria->update($datos)) {
    throw new RuntimeException('Hubo un problema al momento de realizar la operación');
}
```

## Plantilla homologada

```php
<?php

namespace App\Services\{Modulo};

use App\Models\{Modulo}\{Entidad};
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * {Resumen del catálogo / dominio}.
 *
 * {Descripción: listado, CRUD, side effects relevantes}.
 */
class {Entidad}Service
{
    /**
     * Lista {entidades} con filtros opcionales.
     *
     * @param mixed $filtro Ejemplo de filtro.
     * @return Collection<int, {Entidad}>
     */
    public function listar($filtro = null): Collection
    {
        $query = {Entidad}::query();

        // aplicar filtros...

        return $query->get();
    }

    /**
     * Crea una {entidad}.
     *
     * @param array<string, mixed> $datos Campos validados.
     * @return {Entidad} Registro creado.
     *
     * @throws RuntimeException Si no se pudo crear.
     */
    public function crear(array $datos): {Entidad}
    {
        $modelo = {Entidad}::create($datos);

        if (!$modelo) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }

        return $modelo;
    }

    /**
     * Actualiza una {entidad}.
     *
     * @param {Entidad} $modelo Registro a actualizar.
     * @param array<string, mixed> $datos Campos validados.
     * @return void
     *
     * @throws RuntimeException Si falla la actualización.
     */
    public function actualizar({Entidad} $modelo, array $datos): void
    {
        if (!$modelo->update($datos)) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }
    }

    /**
     * Elimina una {entidad}.
     *
     * @param {Entidad} $modelo Registro a eliminar.
     * @return void
     *
     * @throws RuntimeException Si falla la eliminación.
     */
    public function eliminar({Entidad} $modelo): void
    {
        if (!$modelo->delete()) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }
    }
}
```

## Cómo se usa desde el Controller

```php
public function __construct(
    protected CategoriaService $categoriaService
) {}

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

Inyectar por constructor (preferido) o por método; no instanciar con `new` en el controlador.

## Checklist

- [ ] Carpeta / namespace del módulo correctos.
- [ ] Sin dependencias HTTP (`Request`, `response()`, views).
- [ ] Responsabilidad única o cohesiva.
- [ ] PHPDoc clase + métodos públicos (playbook 01).
- [ ] Excepciones de negocio claras; el Controller formatea la respuesta.
- [ ] Reutiliza Models del mismo módulo; puede componer otros Services.

## Referencia

- `app/Services/Cotizaciones/CategoriaService.php`
- `app/Services/Cotizaciones/ClienteService.php`
- `app/Services/Cotizaciones/CotizacionCalculoService.php`
