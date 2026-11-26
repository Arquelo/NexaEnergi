# Playbook 06 — Models

## Objetivo

Mantener Eloquent **delgado**: persistencia, relaciones y helpers ligados al registro. La lógica pesada vive en Services del módulo.

## Ubicación y namespace

```
app/Models/{Modulo}/{Entidad}.php
Namespace: App\Models\{Modulo}
```

Ejemplo: `app/Models/Cotizaciones/Categoria.php` → `App\Models\Cotizaciones`.

## Responsabilidad

| Sí | No |
|----|----|
| `$fillable` / `$casts` / `$table` | Dimensionamiento, ROI, gráficas |
| Relaciones (`belongsTo`, `hasMany`, …) | Registro/sincronización compleja de líneas |
| Scopes de consulta simples | Envío de correo / generación de PDF |
| `booted` / eventos de modelo puntuales | Validación HTTP |
| Helpers de archivo/cálculo **ligados al registro** | Orquestación multi-entidad |

Ejemplos válidos en el Model: `subirArchivo`, `calcularPrecio` simple de línea, totales triviales.

Ejemplos que van a Service: armar cotización completa, sincronizar productos, lecturas de factores de cálculo, PDF.

## Plantilla homologada

```php
<?php

namespace App\Models\{Modulo};

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Representa {entidad} del módulo {Modulo}.
 *
 * Persistencia y relaciones; la lógica de negocio pesada está en Services.
 */
class {Entidad} extends Model
{
    /**
     * Atributos asignables masivamente.
     *
     * @var list<string>
     */
    protected $fillable = [
        // ...
    ];

    /**
     * Relación con {otra entidad}.
     *
     * @return BelongsTo
     */
    public function relacion(): BelongsTo
    {
        return $this->belongsTo(Otra::class, 'otra_id');
    }
}
```

## Relación con otras capas

```
Service  → usa Model para leer/escribir
Request  → puede referenciar Model en Rule::unique / exists
Resource → lee atributos/relaciones del Model
Controller → route model binding tipado al Model
```

## Checklist

- [ ] Namespace del módulo.
- [ ] Sin lógica de negocio pesada.
- [ ] Relaciones y fillable claros.
- [ ] PHPDoc de clase y métodos públicos relevantes (playbook 01).
- [ ] No concentrar flujos multi-paso que pertenecen a un Service.

## Referencia

- `app/Models/Cotizaciones/*`
- Reglas: `IA_RULES.md` → sección Models
