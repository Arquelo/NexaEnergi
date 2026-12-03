# Tools — NexaEnergi

Documento del conjunto de **tools serverless** que usa el agente IA.  
Fuente: `AgentesNode/instruction.json` (OpenAPI 3.0.1, versión 1.1.0).

Las tools son un proxy hacia el API del Sistema. Cada operación responde con el sobre estándar:

```json
{
  "success": true,
  "message": "...",
  "data": {},
  "errors": {}
}
```

---

## 1. Qué son y para qué sirven

| Concepto | Detalle |
|----------|---------|
| **Rol** | Herramientas que el Agente IA (NexaBot) invoca con tool-calling |
| **Infraestructura** | Azure Functions (proxy) → API Laravel del Sistema |
| **Base URL** | `https://func-nexaenergi-tools-gxaub2f8bqhpbved.westus3-01.azurewebsites.net` |
| **Dominios** | Prueba, Clientes, Productos, Servicios, Tarifas, Cotizaciones |
| **Implementación** | `AgentesNode/src/functions/` (`clients.js`, `products.js`, `services.js`, `tariffs.js`, `quotes.js`, `HttpExample.js`) |

Flujo típico:

```
Usuario (chat) → Agente IA → Tool serverless → API Sistema → Respuesta → Agente → Usuario
```

---

## 2. Reglas generales del agente

1. **No inventar IDs.** Usar solo IDs devueltos por el sistema o criterios `buscar_*` que resuelvan 1 registro.
2. **Reunir campos** antes de crear o actualizar.
3. Si `success = false`: explicar `message` y corregir con `errors`.
4. **404:** no reintentar el mismo ID.
5. **400 con `errors.matches > 1`:** ser más específico o usar `id` (no repetir el mismo filtro amplio).
6. **500 / 502:** avisar al usuario y no reintentar a ciegas.
7. `data = []` es válido (sin resultados).
8. **Consultas:** nunca listar todo el catálogo para filtrar en el LLM; usar filtros, `sort_by`, `sort_dir` y `limit` en el servidor.
9. `limit` por defecto y máximo = **100**. Default: `sort_by = id`, `sort_dir = desc` (últimos N).
10. Fechas de filtro: `created_at_from/to`, `updated_at_from/to` (`YYYY-MM-DD`).
11. **UPDATE / DELETE:** preferir `id` en path; si no hay ID, body con `buscar_*` (debe resolver 1 registro).
12. **CREATE:** se puede usar ID de FK o `buscar_*` del relacionado.
13. En eliminaciones: **pedir confirmación** al usuario.

---

## 3. Parámetros comunes de listados

Disponibles en la mayoría de endpoints `GET` de colección:

| Parámetro | Tipo | Descripción |
|-----------|------|-------------|
| `limit` | integer 1–100 | Máximo de registros (default 100) |
| `sort_dir` | `asc` \| `desc` | Dirección de orden (default `desc`) |
| `sort_by` | string | Campo de orden (varía por recurso) |
| `created_at_from` / `created_at_to` | date | Rango de alta |
| `updated_at_from` / `updated_at_to` | date | Rango de actualización |

---

## 4. Catálogo de tools

### 4.1 Prueba

| Tool (`operationId`) | Método | Ruta | Descripción |
|----------------------|--------|------|-------------|
| `saludar_usuario` | GET | `/api/HttpExample` | Saludo de prueba. Query obligatorio: `name` |

---

### 4.2 Clientes

| Tool | Método | Ruta | Descripción |
|------|--------|------|-------------|
| `listar_clientes` | GET | `/api/clients` | Listar/buscar clientes (máx. 100) |
| `crear_cliente` | POST | `/api/clients` | Alta de cliente |
| `actualizar_cliente_por_busqueda` | PUT | `/api/clients` | Actualizar sin ID en path (`buscar_*` único) |
| `eliminar_cliente_por_busqueda` | DELETE | `/api/clients` | Eliminar sin ID (`buscar_*` único; pedir confirmación) |
| `obtener_cliente` | GET | `/api/clients/{id}` | Detalle por ID |
| `actualizar_cliente` | PUT | `/api/clients/{id}` | Actualizar por ID (parcial OK) |
| `eliminar_cliente` | DELETE | `/api/clients/{id}` | Eliminar por ID (pedir confirmación) |

**Filtros de listado:** `nombre`, `correo`, `telefono`, `servicio_cfe`  
**Orden (`sort_by`):** `id`, `nombre`, `correo`, `telefono`, `created_at`, `updated_at`, `fecha_expiracion`

**Alta — campos obligatorios:** `nombre`, `telefono`, `descuento` (0\|1), `fecha_expiracion`  
**Opcionales:** `correo`, `servicio_cfe`

**Búsqueda (`buscar_*`):** `id`, `buscar_nombre`, `buscar_correo`, `buscar_telefono`, `buscar_servicio_cfe`  
Debe resolver **exactamente 1** cliente; si hay varios → 400 ambiguo.

---

### 4.3 Productos

| Tool | Método | Ruta | Descripción |
|------|--------|------|-------------|
| `listar_productos` | GET | `/api/products` | Listar productos (máx. 100) |
| `crear_producto` | POST | `/api/products` | Alta (`categoria_id`\|`buscar_categoria`, `moneda_id`\|`buscar_moneda`) |
| `actualizar_producto_por_busqueda` | PUT | `/api/products` | Actualizar sin ID (`buscar_producto` y/o `buscar_marca` únicos) |
| `eliminar_producto_por_busqueda` | DELETE | `/api/products` | Baja lógica sin ID (pedir confirmación) |
| `obtener_producto` | GET | `/api/products/{id}` | Detalle por ID |
| `actualizar_producto` | PUT | `/api/products/{id}` | Actualizar por ID (parcial OK) |
| `eliminar_producto` | DELETE | `/api/products/{id}` | Baja lógica por ID (pedir confirmación) |

**Filtros de listado:** `producto`, `caracteristicas`, `marca`, `categoria_id`, `moneda_id`, `tipo_producto_id`  
**`tipo_producto_id`:** `1` panel · `2` inversor · `3` servicio · `4` producto  
**Orden (`sort_by`):** `id`, `producto`, `marca`, `precio_mxn`, `orden`, `created_at`, `updated_at`

**Alta — campos obligatorios:**  
`producto`, `caracteristicas`, `precio_mxn`, `precio_usd`, `descuento`, `marca`, `capacidad`, `consumo_bimestral`, `orden`  
Más `categoria_id` **o** `buscar_categoria`, y `moneda_id` **o** `buscar_moneda`.

**Nota:** la eliminación de productos es **baja lógica** (no borrado físico).

---

### 4.4 Servicios (solo lectura)

| Tool | Método | Ruta | Descripción |
|------|--------|------|-------------|
| `listar_servicios` | GET | `/api/services` | Listar servicios (máx. 100) |
| `obtener_servicio` | GET | `/api/services/{id}` | Detalle por ID |

**Filtros:** `servicio`, `descripcion`  
**Orden (`sort_by`):** `id`, `servicio`, `orden`, `created_at`, `updated_at`

No hay create / update / delete vía tools.

---

### 4.5 Tarifas

| Tool | Método | Ruta | Descripción |
|------|--------|------|-------------|
| `listar_tarifas` | GET | `/api/tariffs` | Listar tarifas (máx. 100) |
| `actualizar_tarifa_por_busqueda` | PUT | `/api/tariffs` | Actualizar sin ID (`buscar_tarifa` único) |
| `obtener_tarifa` | GET | `/api/tariffs/{id}` | Detalle por ID |
| `actualizar_tarifa` | PUT | `/api/tariffs/{id}` | Actualizar por ID |

**Filtros:** `tarifa`, `tipo_tarifa_id`  
**`tipo_tarifa_id`:** `1` residencial · `2` empresarial  
**Orden (`sort_by`):** `id`, `tarifa`, `costo`, `tipo_tarifa_id`, `created_at`, `updated_at`

**Campos editables:** `tarifa`, `costo`, `pago_anual`, `pago_bimestral`

**Nota:** no hay alta ni baja de tarifas vía tools (solo consulta y actualización).

---

### 4.6 Cotizaciones

| Tool | Método | Ruta | Descripción |
|------|--------|------|-------------|
| `listar_cotizaciones` | GET | `/api/quotes` | Listar cotizaciones (máx. 100) |
| `crear_cotizacion` | POST | `/api/quotes` | Crear cotización |
| `actualizar_cotizacion_por_busqueda` | PUT | `/api/quotes` | Actualizar cabecera sin ID |
| `obtener_cotizacion` | GET | `/api/quotes/{id}` | Detalle |
| `actualizar_cotizacion` | PUT | `/api/quotes/{id}` | Actualizar cabecera por ID |
| `registrar_panel_cotizacion` | POST | `/api/quotes/{id}/panel` | Registrar panel (tipo 1) |
| `registrar_inversor_cotizacion` | POST | `/api/quotes/{id}/inverter` | Registrar inversor y recalcular (tipo 2) |
| `finalizar_cotizacion` | POST | `/api/quotes/{id}/finalize` | Finalizar (`status_id = 2`) |
| `generar_pdf_cotizacion` | POST | `/api/quotes/{id}/pdf` | Generar PDF (`data.url_pdf`) |
| `enviar_correo_cotizacion` | POST | `/api/quotes/{id}/email` | Enviar por correo (genera PDF si falta) |

**Filtros de listado:** `cliente_id`, `status_id`, `numero_servicio`  
**`status_id`:** `1` pendiente · `2` finalizado · `3` cancelado  
**Orden (`sort_by`):** `id`, `cliente_id`, `status_id`, `numero_servicio`, `created_at`, `updated_at`, `fecha_inicial`

#### Alta de cotización

**Obligatorios:** `telefono`, `direccion`, `numero_servicio`, `recibo_id` (1\|2), `consumo` (array de números ≥ 0)  
**Cliente:** `cliente_id` **o** `buscar_cliente_nombre` / `buscar_cliente_correo` / `buscar_cliente_telefono`  
**Tarifa:** `tarifa_id` **o** `buscar_tarifa`  
**Opcional:** `correo`

#### Panel / inversor

Body: `producto_id` **o** `buscar_producto` (+ `buscar_marca` opcional para desambiguar).

#### Actualización por búsqueda

Criterios: `id` \| `buscar_numero_servicio` \| `cliente_id` (debe ser único).

---

## 5. Flujo tipico de cotización con tools

1. `listar_clientes` / `crear_cliente` — asegurar cliente.
2. `listar_tarifas` — elegir tarifa.
3. `crear_cotizacion` — alta con consumos del recibo.
4. `listar_productos` (`tipo_producto_id=1`) → `registrar_panel_cotizacion`.
5. `listar_productos` (`tipo_producto_id=2`) → `registrar_inversor_cotizacion`.
6. `obtener_cotizacion` — revisar detalle.
7. `finalizar_cotizacion`.
8. `generar_pdf_cotizacion` y/o `enviar_correo_cotizacion`.

---

## 6. Respuestas y errores

| Código / caso | Qué hacer |
|---------------|-----------|
| `200` / `201` + `success: true` | Operación OK; usar `data` |
| `success: false` | Explicar `message` y corregir `errors` |
| `400` ambiguo (`matches > 1`) | Pedir más detalle al usuario o usar `id`; no repetir el mismo filtro |
| `404` | No reintentar el mismo ID |
| `500` / `502` | Avisar; no reintentar a ciegas |
| `data: []` | Sin resultados (válido) |

Estructura de ambigüedad (ejemplo conceptual):

- `errors.matches` — cantidad de coincidencias  
- `errors.ids` — IDs encontrados  
- `errors.hint` — pista para desambiguar  

---

## 7. Resumen por dominio

| Dominio | Lectura | Alta | Actualización | Baja | Acciones especiales |
|---------|---------|------|---------------|------|---------------------|
| Prueba | — | — | — | — | Saludo |
| Clientes | Sí | Sí | Sí (ID o búsqueda) | Sí | — |
| Productos | Sí | Sí | Sí (ID o búsqueda) | Sí (lógica) | — |
| Servicios | Sí | No | No | No | Solo lectura |
| Tarifas | Sí | No | Sí (ID o búsqueda) | No | — |
| Cotizaciones | Sí | Sí | Sí (cabecera) | No | Panel, inversor, finalizar, PDF, correo |

**Total de tools (`operationId`):** 31

---

## 8. Relación con el resto de la documentación

| Documento | Relación |
|-----------|----------|
| `Casos_de_Uso_NexaEnergi.md` | CU-23 y CU-24 usan este catálogo de tools |
| `Manual_Usuario_NexaEnergi.md` | Mismo flujo de cotización, vía UI |
| `Manual_Administrador_NexaEnergi.md` | Catálogos que las tools consultan/actualizan |
| `Proyecto3_Agentes_Serverless_Tools.md` | Cumple el entregable de diseño del conjunto de tools |

---

## 9. Archivos de referencia

- Contrato OpenAPI: `AgentesNode/instruction.json`
- Functions: `AgentesNode/src/functions/*.js`
- API backend: `Sistema/routes/api.php` (prefijo `v1/agent`)
