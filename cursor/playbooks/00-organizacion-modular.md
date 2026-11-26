# Playbook 00 — Organización modular

## Objetivo

Homologar la ubicación y el naming de cada artefacto para que cualquier feature nueva siga el mismo mapa mental.

## Estructura canónica

```
app/
├── Services/{Modulo}/
│   └── {Entidad}{Responsabilidad?}Service.php
├── Http/
│   ├── Controllers/{Modulo}/
│   │   └── {Prefijo?}{Entidad}Controller.php
│   ├── Requests/{Modulo}/
│   │   └── {Accion}{Entidad}Request.php
│   └── Resources/{Modulo}/
│       └── {Entidad|Uso}Resource.php
└── Models/{Modulo}/
    └── {Entidad}.php
```

**Convenio crítico**

| Capa | Ubicación | Namespace |
|------|-----------|-----------|
| Service | `app/Services/{Modulo}/` | `App\Services\{Modulo}` |
| Controller | `app/Http/Controllers/{Modulo}/` | `App\Http\Controllers\{Modulo}` |
| Form Request | `app/Http/Requests/{Modulo}/` | `App\Http\Requests\{Modulo}` |
| Resource | `app/Http/Resources/{Modulo}/` | `App\Http\Resources\{Modulo}` |
| Model | `app/Models/{Modulo}/` | `App\Models\{Modulo}` |

> Services **nunca** van bajo `app/Http/Services/`.

## Módulos existentes

| Módulo | Uso típico |
|--------|------------|
| `Cotizaciones` | Catálogos, cotización, tarifas, productos, PDF, mail |
| `Auth` | Login / sesión |
| `System` | Catálogos de sistema (usuarios, etc.) |

Al crear un módulo nuevo, replicar la misma estructura en las cinco capas.

## Flujo de capas

```
┌─────────────┐     ┌──────────────┐     ┌─────────────┐     ┌─────────┐
│ Controller  │────▶│ Form Request │────▶│   Service   │────▶│  Model  │
│ (HTTP only) │     │ (validate)   │     │ (business)  │     │ (ORM)   │
└──────┬──────┘     └──────────────┘     └─────────────┘     └─────────┘
       │
       ▼
┌─────────────┐
│  Resource   │  → JSON
│  View       │  → Blade
└─────────────┘
```

## Naming

| Tipo | Patrón | Ejemplos |
|------|--------|----------|
| Service | `{Entidad}{Responsabilidad?}Service` | `CategoriaService`, `CotizacionPdfService` |
| Controller | `{Prefijo?}{Entidad}Controller` | `CatCategoriaController`, `CotizacionController` |
| Request | `{Accion}{Entidad}Request` | `StoreCategoriaRequest`, `RegistrarProductoCotizacionRequest` |
| Resource | `{Entidad\|Uso}Resource` | `CategoriaResource`, `SeleccionarProductoResource` |
| Model | `{Entidad}` | `Categoria`, `Cotizacion` |

Prefijos de controlador habituales:

- `Cat*` → catálogos CRUD (HTML + JSON).
- Sin prefijo → flujos de negocio (cotización, productos de cotización).

## Checklist al agregar un endpoint / feature

1. **Request** en `app/Http/Requests/{Modulo}/` con `failedValidation()` del proyecto.
2. **Service** — método en uno existente o clase nueva si la responsabilidad es distinta.
3. **Resource** — si la salida es JSON estructurado.
4. **Controller** — solo orquestación; type-hint Request + Service.
5. **Model** — solo si hace falta persistencia/relación nueva.
6. **PHPDoc** en clase y métodos públicos (ver playbook 01).
7. **Ruta** sin cambiar contratos JSON del frontend salvo solicitud explícita.

## Anti-patrones

- God-service con PDF + mail + CRUD + cálculos en una sola clase.
- `Validator::make` dentro del controlador.
- Lógica de negocio en el Resource o en el Model.
- Duplicar el mismo shape JSON a mano en el controlador en lugar de un Resource.
- Crear carpetas fuera del módulo (ej. `Services/Categoria/` suelto).
