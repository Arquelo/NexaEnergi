# Playbook 01 — PHPDoc y PSR-12

## Objetivo

Todo archivo PHP nuevo o modificado en Controllers, Services, Requests, Resources y Models debe cumplir **PSR-12** (estilo) y el **PHPDoc obligatorio** del proyecto.

## PSR-12 (resumen operativo)

Aplicar siempre:

1. `<?php` en la primera línea; namespace declarado a continuación.
2. Una declaración por `use`; imports ordenados (clases → funciones → constantes si aplica).
3. Llaves de clase/método en línea nueva; apertura del cuerpo en la misma línea del `if`/`for`/`try`.
4. Indentación de **4 espacios** (no tabs).
5. Líneas preferiblemente ≤ 120 caracteres; romper argumentos de forma legible.
6. Visibilidad explícita en propiedades y métodos (`public` / `protected` / `private`).
7. Tipos de retorno y parámetros tipados cuando sea posible (`: void`, `: JsonResponse`, `array<string, mixed>`, etc.).
8. Espacio alrededor de operadores; sin espacios dentro de `( )` vacíos innecesarios.
9. Constructor property promotion permitido (Laravel moderno), documentado en PHPDoc del `__construct`.

```php
<?php

namespace App\Services\Cotizaciones;

use App\Models\Cotizaciones\Categoria;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * Gestiona el catálogo de categorías de producto.
 *
 * Incluye listado con filtros, tipos de producto y CRUD básico.
 */
class CategoriaService
{
    public function listar($tipoProductoId = null, ?string $categoria = null): Collection
    {
        // ...
    }
}
```

## PHPDoc obligatorio

Toda **clase** y todo **método público** debe documentarse.

### Estructura mínima

1. **Resumen** — una línea corta (qué hace).
2. **Descripción** — uno o más renglones (flujo, validaciones, side effects).
3. **`@param`** — cada argumento: tipo + nombre + descripción. Omitir solo si no hay parámetros.
4. **`@return`** — tipo(s) y descripción. En `void`, indicar `@return void`.
5. **`@throws`** — cuando el método lanza excepciones de negocio relevantes.

También documentar la clase con resumen + rol en el módulo.

### Plantilla de clase

```php
/**
 * {Resumen en una línea}.
 *
 * {Descripción del rol dentro del módulo y responsabilidades}.
 */
class EjemploService
{
}
```

### Plantilla de método

```php
/**
 * {Resumen en una línea}.
 *
 * {Descripción del comportamiento / flujo}.
 *
 * @param Tipo $nombre Descripción del argumento.
 * @return TipoDesalida Descripción de lo que retorna.
 *
 * @throws RuntimeException Cuando falla la operación de negocio.
 */
public function metodo(Tipo $nombre): TipoDesalida
{
}
```

### Tipos en PHPDoc

Preferir genéricos claros:

| Caso | Anotación |
|------|-----------|
| Array asociativo | `array<string, mixed>` |
| Colección Eloquent | `Collection<int, Categoria>` |
| Unión de retorno | `View\|JsonResponse` |
| Nullable | `?string`, `UploadedFile\|null` |

### Qué no documentar de más

- No repetir el nombre del método como única descripción.
- No inventar `@author` / `@since` salvo convención del equipo.
- Métodos `private`/`protected` internos: documentar si la lógica no es obvia; no es obligatorio el mismo nivel que en públicos.

## Checklist de revisión

- [ ] Namespace y carpeta coinciden con el módulo.
- [ ] Imports usados y sin sobrantes.
- [ ] Tipado de parámetros y retorno en firma PHP.
- [ ] PHPDoc de clase presente.
- [ ] PHPDoc de cada método público con `@param` / `@return` / `@throws` según aplique.
- [ ] Indentación 4 espacios, estilo PSR-12.
- [ ] Al modificar un método, el PHPDoc se actualiza en el mismo cambio.

## Referencias

- Código de referencia: `CategoriaService`, `CatCategoriaController`, `StoreCategoriaRequest`.
- Estándar: [PSR-12](https://www.php-fig.org/psr/psr-12/).
- Reglas del repo: `IA_RULES.md` → sección «Documentación PHPDoc».
