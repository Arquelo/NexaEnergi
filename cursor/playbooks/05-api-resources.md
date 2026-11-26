# Playbook 05 — API Resources

## Objetivo

Homologar la transformación de Models/colecciones a JSON (o datos consumibles por el frontend) sin ensuciar el Controller.

## Ubicación y namespace

```
app/Http/Resources/{Modulo}/{Entidad|Uso}Resource.php
Namespace: App\Http\Resources\{Modulo}
```

Ejemplos:

- Por entidad: `CategoriaResource`, `ClienteResource`, `TarifaResource`.
- Por uso/pantalla: `SeleccionarProductoResource`, `EditarCotizacionResource`, `ProductosInicialesResource`.

Extiende `Illuminate\Http\Resources\Json\JsonResource`.

## Responsabilidad

| Sí | No |
|----|----|
| Mapear atributos / relaciones a un array estable | Validar input |
| Defaults seguros (`?? ''`, `?? null`) | Persistencia / side effects |
| Documentar usos (qué controller/método lo consume) | Armar payloads internos de PDF si ya hay arrays |
| Reutilizar Resources existentes | Duplicar el mismo shape en el Controller |

## Shape y consumo

Colección:

```php
return response()->json([
    'data' => CategoriaResource::collection($data),
]);
```

Ítem:

```php
return response()->json([
    'data' => new CategoriaResource($modelo),
]);
```

Mantener el contrato JSON del frontend; no renombrar claves sin solicitud explícita.

## Relaciones

Cargar relaciones en el Service/Controller (`with(...)`) antes de serializar. En el Resource, acceso defensivo:

```php
'tipo_producto' => $this->tipoProducto->tipo_producto ?? '',
```

No disparar N+1 desde el Resource si se puede evitar.

## Plantilla homologada

```php
<?php

namespace App\Http\Resources\{Modulo};

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforma {Entidad} para respuestas JSON del módulo.
 *
 * Usos: {Controller}@{metodo}, …
 */
class {Entidad}Resource extends JsonResource
{
    /**
     * Convierte el recurso a array.
     *
     * @param Request $request Petición actual (contexto de serialización).
     * @return array<string, mixed> Payload expuesto al cliente.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            // 'campo' => $this->campo ?? '',
            // 'relacion' => $this->relacion->atributo ?? '',
        ];
    }
}
```

Documentar en el PHPDoc de clase (o comentario de método) **dónde se usa**, para evitar Resources huérfanos o duplicados:

```php
/**
 * Transforma categoría para listados del catálogo.
 *
 * Usos: CatCategoriaController@index
 */
```

## Cuándo crear un Resource nuevo

- El shape difiere del Resource existente (otras claves / profundidad).
- Es un payload de pantalla específica (selección, edición, resumen).
- Reutilizar con `whenLoaded` / condicionales si el shape es el mismo en varios endpoints.

No crear un Resource por cada endpoint si el array es idéntico.

## Checklist

- [ ] Carpeta / namespace del módulo.
- [ ] Extiende `JsonResource`.
- [ ] PHPDoc de clase (rol + usos) y de `toArray` (playbook 01).
- [ ] Sin lógica de negocio ni validación.
- [ ] Defaults defensivos en campos/relaciones opcionales.
- [ ] Controller no arma el mismo array a mano.

## Referencia

- `app/Http/Resources/Cotizaciones/CategoriaResource.php`
- `app/Http/Resources/Cotizaciones/ClienteResource.php`
- `app/Http/Resources/Cotizaciones/SeleccionarProductoResource.php`
