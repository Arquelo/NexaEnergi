# Playbook 04 — Form Requests

## Objetivo

Centralizar la validación HTTP en clases por acción, con el shape de error JSON del proyecto (status `400`, no el `422` por defecto de Laravel).

## Ubicación y namespace

```
app/Http/Requests/{Modulo}/{Accion}{Entidad}Request.php
Namespace: App\Http\Requests\{Modulo}
```

Acciones habituales:

| Prefijo | Uso |
|---------|-----|
| `Store*` | Alta |
| `Update*` | Actualización |
| `Registrar*` | Flujos especiales de registro |

Ejemplos: `StoreCategoriaRequest`, `UpdateCategoriaRequest`, `RegistrarProductoCotizacionRequest`.

## Responsabilidad

| Sí | No |
|----|----|
| `authorize()`, `rules()`, mensajes de validación | Lógica de negocio / persistencia |
| `Rule::unique` / `exists` / ignores de update | Llamar al Service |
| `failedValidation()` con shape del proyecto | Dejar el 422 JSON de Laravel |
| Leer parámetros de ruta para ignores | Transformar la respuesta de éxito |

## Contrato de error obligatorio

**Siempre** sobrescribir `failedValidation()`:

```php
protected function failedValidation(Validator $validator): void
{
    throw new HttpResponseException(response()->json([
        'message' => 'Error al procesar los datos',
        'details' => implode('<br>', $validator->errors()->all()),
    ], 400));
}
```

Shape esperado por el frontend:

```json
{
  "message": "Error al procesar los datos",
  "details": "El campo ... es obligatorio.<br>..."
}
```

## `authorize()`

Por defecto `return true` en flujos actuales. Si hay permisos específicos, validarlos aquí o vía policies, y documentarlo en el PHPDoc.

## Reglas: Store vs Update

**Store** — unicidad sin ignore:

```php
'categoria' => [
    'required',
    'string',
    Rule::unique(Categoria::class, 'categoria'),
],
```

**Update** — unicidad ignorando el registro actual (vía route binding):

```php
/** @var Categoria $categoria */
$categoria = $this->route('Categoría');

return [
    'categoria' => [
        'required',
        'string',
        Rule::unique(Categoria::class, 'categoria')->ignore($categoria->id),
    ],
];
```

Preferir `Rule::exists(Model::class, 'id')` frente a strings de tabla crudos cuando el modelo exista.

## Plantilla homologada (Store)

```php
<?php

namespace App\Http\Requests\{Modulo};

use App\Models\{Modulo}\{Entidad};
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * Valida el alta de {entidad}.
 *
 * {Descripción de reglas clave: unicidad, exists, etc.}.
 */
class Store{Entidad}Request extends FormRequest
{
    /**
     * Autoriza la petición.
     *
     * @return bool Siempre true en este flujo.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación para crear {entidad}.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            // 'campo' => ['required', 'string', Rule::unique(...)]
        ];
    }

    /**
     * Devuelve el error de validación en el formato JSON del proyecto.
     *
     * @param Validator $validator Validador con los errores.
     * @return void
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'message' => 'Error al procesar los datos',
            'details' => implode('<br>', $validator->errors()->all()),
        ], 400));
    }
}
```

## Consumo en el Controller

```php
public function store(StoreCategoriaRequest $request): JsonResponse
{
    $this->categoriaService->crear($request->validated());
    // ...
}
```

Nunca revalidar los mismos campos en el Service salvo reglas de negocio adicionales (estado, inconsistencias, etc.).

## Checklist

- [ ] Una clase por acción / conjunto de reglas.
- [ ] Namespace del módulo.
- [ ] `failedValidation()` con `message` + `details` y status `400`.
- [ ] `authorize()` explícito.
- [ ] PHPDoc clase + métodos públicos (playbook 01).
- [ ] Update con `ignore()` del registro actual cuando aplique unique.
- [ ] Sin lógica de persistencia.

## Referencia

- `app/Http/Requests/Cotizaciones/StoreCategoriaRequest.php`
- `app/Http/Requests/Cotizaciones/UpdateCategoriaRequest.php`
