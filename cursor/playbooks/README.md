# Playbooks de homologación — AllElectric Laravel

Guías operativas para agentes y desarrolladores. Cada playbook define **cómo diseñar, ubicar, documentar y usar** una capa del stack modular.

## Principio

```
Request (HTTP) → Controller → Form Request → Service → Model
                              Controllers → Resource / View / JSON
```

El controlador solo orquesta. La validación, la lógica de negocio y la transformación de respuesta viven en capas separadas, **agrupadas por módulo**.

## Índice

| # | Playbook | Cubertura |
|---|----------|-----------|
| 00 | [Organización modular](./00-organizacion-modular.md) | Carpetas, namespaces, flujo al agregar features |
| 01 | [PHPDoc y PSR-12](./01-phpdoc-y-psr12.md) | Estilo de código y documentación obligatoria |
| 02 | [Services](./02-services.md) | Diseño, responsabilidades, plantilla |
| 03 | [Controllers](./03-controllers.md) | Orquestación HTTP, mensajes base, plantilla |
| 04 | [Form Requests](./04-form-requests.md) | Validación, `failedValidation`, plantilla |
| 05 | [API Resources](./05-api-resources.md) | Transformación JSON, plantilla |
| 06 | [Models](./06-models.md) | Persistencia delgada, qué sí / qué no |

## Referencia viva del proyecto

- Reglas globales: [`IA_RULES.md`](../../IA_RULES.md)
- Patrón de referencia: módulo `Cotizaciones`
  - Controller: `app/Http/Controllers/Cotizaciones/CatCategoriaController.php`
  - Service: `app/Services/Cotizaciones/CategoriaService.php`
  - Request: `app/Http/Requests/Cotizaciones/StoreCategoriaRequest.php`
  - Resource: `app/Http/Resources/Cotizaciones/CategoriaResource.php`

## Uso para agentes

1. Antes de crear o modificar una capa, leer el playbook correspondiente.
2. Respetar el módulo (`Cotizaciones`, `Auth`, `System`, …).
3. Documentar clase y métodos públicos según [01-phpdoc-y-psr12](./01-phpdoc-y-psr12.md).
4. No mezclar responsabilidades entre capas.
