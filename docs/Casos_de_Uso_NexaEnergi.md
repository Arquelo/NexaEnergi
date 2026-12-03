# Casos de Uso — NexaEnergi

Documento de casos de uso del sistema NexaEnergi: cotización solar, catálogos y asistencia con agente IA (tools serverless).

---

## 1. Actores

| Actor | Descripción |
|-------|-------------|
| **Usuario operativo** | Persona que gestiona clientes y genera/envía cotizaciones desde la interfaz web. |
| **Administrador** | Persona que mantiene catálogos (tarifas, productos, categorías, factores, usuarios, etc.). |
| **Cliente final** | Destinatario de la cotización (recibe PDF / correo). No inicia sesión en el sistema. |
| **Agente IA (NexaBot)** | Asistente conversacional que consulta y opera el sistema mediante tools serverless. |
| **Sistema** | Aplicación web Laravel + APIs + Azure Functions que ejecutan las operaciones. |

---

## 2. Diagrama de alcance (resumen)

```
Usuario / Admin / Agente IA
        │
        ▼
   NexaEnergi (Web / Chat)
        │
        ├── Catálogos (clientes, tarifas, productos, …)
        ├── Flujo de cotización (crear → panel → inversor → finalizar → enviar)
        └── Tools serverless (API agente)
```

---

## 3. Casos de uso — Acceso

### CU-01 Iniciar sesión

| Campo | Detalle |
|-------|---------|
| **Actor** | Usuario operativo / Administrador |
| **Precondición** | Contar con usuario y contraseña activos |
| **Flujo principal** | 1. Abrir la URL del sistema. 2. Capturar usuario y contraseña. 3. Confirmar acceso. |
| **Postcondición** | Sesión activa y menú disponible |
| **Alternativas** | Credenciales inválidas → mensaje de error y no se inicia sesión |

### CU-02 Cerrar sesión

| Campo | Detalle |
|-------|---------|
| **Actor** | Usuario operativo / Administrador |
| **Precondición** | Sesión iniciada |
| **Flujo principal** | Menú de usuario → Cerrar sesión |
| **Postcondición** | Sesión finalizada; se regresa a la pantalla de login |

---

## 4. Casos de uso — Clientes

### CU-03 Consultar clientes

| Campo | Detalle |
|-------|---------|
| **Actor** | Usuario operativo / Administrador / Agente IA |
| **Precondición** | Sesión iniciada (web) o conversación activa (agente) |
| **Flujo principal** | Catálogos → Clientes → aplicar filtros (nombre, teléfono, correo, servicio CFE) → Buscar |
| **Postcondición** | Lista de clientes filtrada |
| **Notas** | El agente usa tools de listado/búsqueda con filtros y límite (máx. 100) |

### CU-04 Crear cliente

| Campo | Detalle |
|-------|---------|
| **Actor** | Usuario operativo / Administrador / Agente IA |
| **Precondición** | Sesión iniciada |
| **Flujo principal** | Clientes → Nuevo → capturar nombre, teléfono, correo, servicio CFE, descuento, fecha de expiración (e imagen opcional) → Registrar |
| **Postcondición** | Cliente disponible para cotizaciones |
| **Alternativas** | Datos incompletos o inválidos → el sistema rechaza el alta |

### CU-05 Actualizar cliente

| Campo | Detalle |
|-------|---------|
| **Actor** | Usuario operativo / Administrador / Agente IA |
| **Precondición** | Cliente existente |
| **Flujo principal** | Ubicar cliente → Editar → modificar campos → Actualizar |
| **Postcondición** | Datos del cliente actualizados |
| **Notas** | El agente puede actualizar por `id` o por búsqueda única (`buscar_*`) |

### CU-06 Eliminar cliente

| Campo | Detalle |
|-------|---------|
| **Actor** | Usuario operativo / Administrador / Agente IA |
| **Precondición** | Cliente existente |
| **Flujo principal** | Ubicar cliente → Eliminar → confirmar |
| **Postcondición** | Cliente eliminado del catálogo |
| **Alternativas** | Sin confirmación → no se elimina |

---

## 5. Casos de uso — Cotización (flujo principal)

### CU-07 Crear cotización

| Campo | Detalle |
|-------|---------|
| **Actor** | Usuario operativo / Administrador / Agente IA |
| **Precondición** | Cliente y tarifa existentes |
| **Flujo principal** | Inicio → seleccionar cliente, teléfono, correo, dirección, no. servicio, tarifa, recibo y consumos → Iniciar cotización |
| **Postcondición** | Cotización creada en estado pendiente; se habilitan Paneles, Inversores y Cotización |
| **Alternativas** | Faltan datos obligatorios o precisión insuficiente → no inicia |

### CU-08 Seleccionar panel solar

| Campo | Detalle |
|-------|---------|
| **Actor** | Usuario operativo / Administrador / Agente IA |
| **Precondición** | Cotización activa |
| **Flujo principal** | Menú Paneles → elegir producto panel → registrar en la cotización |
| **Postcondición** | Panel asociado a la cotización |

### CU-09 Seleccionar inversor

| Campo | Detalle |
|-------|---------|
| **Actor** | Usuario operativo / Administrador / Agente IA |
| **Precondición** | Cotización activa (idealmente con panel) |
| **Flujo principal** | Menú Inversores → elegir inversor manualmente **o** usar cálculo automático → registrar |
| **Postcondición** | Inversor asociado a la cotización |

### CU-10 Editar productos de la cotización

| Campo | Detalle |
|-------|---------|
| **Actor** | Usuario operativo / Administrador |
| **Precondición** | Cotización activa |
| **Flujo principal** | Cotización → Editar Productos → buscar/agregar/ajustar → Recalcular si aplica |
| **Postcondición** | Detalle y totales actualizados |

### CU-11 Gestionar servicios de la cotización

| Campo | Detalle |
|-------|---------|
| **Actor** | Usuario operativo / Administrador |
| **Precondición** | Cotización activa |
| **Flujo principal** | Cotización → Servicios → asociar o ajustar servicios del catálogo |
| **Postcondición** | Servicios reflejados en la propuesta |

### CU-12 Finalizar cotización

| Campo | Detalle |
|-------|---------|
| **Actor** | Usuario operativo / Administrador / Agente IA |
| **Precondición** | Cotización armada (panel/inversor/productos según reglas del sistema) |
| **Flujo principal** | Cotización → Finalizar Cotización |
| **Postcondición** | Cotización marcada como finalizada (`status_id = 2`) |

### CU-13 Descargar PDF de cotización

| Campo | Detalle |
|-------|---------|
| **Actor** | Usuario operativo / Administrador / Agente IA |
| **Precondición** | Cotización existente |
| **Flujo principal** | Cotización → Descargar Pdf |
| **Postcondición** | Se genera/descarga el PDF de la propuesta (residencial o empresarial según tarifa) |

### CU-14 Enviar cotización por correo

| Campo | Detalle |
|-------|---------|
| **Actor** | Usuario operativo / Administrador / Agente IA |
| **Precondición** | Cotización con correo válido del cliente |
| **Flujo principal** | Cotización → Enviar Al Correo |
| **Postcondición** | Correo enviado al cliente final con la propuesta |
| **Alternativas** | Sin correo → botón deshabilitado / operación rechazada |

---

## 6. Casos de uso — Catálogos de administración

### CU-15 Administrar tarifas

| Campo | Detalle |
|-------|---------|
| **Actor** | Administrador |
| **Precondición** | Sesión de administrador |
| **Flujo principal** | Catálogos → Tarifas → consultar / crear / editar / eliminar |
| **Extensiones** | Configurar subdetalles: verano, fuera de verano, detalles, información DAC, textos PDF residencial/empresarial |
| **Postcondición** | Tarifas listas para usarse en cotizaciones |

### CU-16 Administrar servicios

| Campo | Detalle |
|-------|---------|
| **Actor** | Administrador |
| **Flujo principal** | Catálogos → Servicios → filtrar / consultar / editar |
| **Postcondición** | Catálogo de servicios actualizado |

### CU-17 Administrar categorías

| Campo | Detalle |
|-------|---------|
| **Actor** | Administrador |
| **Flujo principal** | Catálogos → Categorías → ver / crear / actualizar / eliminar |
| **Postcondición** | Categorías disponibles para clasificar productos |

### CU-18 Administrar productos

| Campo | Detalle |
|-------|---------|
| **Actor** | Administrador / Agente IA |
| **Flujo principal** | Catálogos → Productos → filtrar / crear / editar / eliminar (precios, capacidad, marca, categoría, foto, etc.) |
| **Postcondición** | Catálogo de paneles, inversores y demás productos actualizado |

### CU-19 Administrar productos iniciales

| Campo | Detalle |
|-------|---------|
| **Actor** | Administrador |
| **Flujo principal** | Catálogos → Productos Iniciales → crear / editar / eliminar; definir sincronización con paneles |
| **Postcondición** | Productos base configurados para el armado de cotizaciones |

### CU-20 Administrar factores de producción solar

| Campo | Detalle |
|-------|---------|
| **Actor** | Administrador |
| **Flujo principal** | Catálogos → Factores Producción Solar → editar valor del factor |
| **Postcondición** | Valores usados en cálculos de producción/consumo actualizados |
| **Regla** | El nombre del factor no se modifica; solo el valor |

### CU-21 Administrar usuarios

| Campo | Detalle |
|-------|---------|
| **Actor** | Administrador |
| **Flujo principal** | Catálogos → Usuarios → ver / crear / actualizar / eliminar |
| **Postcondición** | Accesos al sistema actualizados |

---

## 7. Casos de uso — Agente IA

### CU-22 Consultar asistencia IA

| Campo | Detalle |
|-------|---------|
| **Actor** | Usuario operativo / Administrador |
| **Precondición** | Sesión iniciada |
| **Flujo principal** | Menú de usuario → Asistencia IA → escribir pregunta → recibir respuesta |
| **Postcondición** | Orientación o acción ejecutada vía tools |

### CU-23 Operar catálogos vía agente (tools)

| Campo | Detalle |
|-------|---------|
| **Actor** | Agente IA (invocado por el usuario) |
| **Precondición** | Tools serverless disponibles (clientes, productos, tarifas, servicios, cotizaciones) |
| **Flujo principal** | 1. Usuario pide una acción en lenguaje natural. 2. El agente decide tool(s). 3. Llama Azure Functions / API. 4. Interpreta `success`, `message`, `data|errors`. 5. Responde al usuario. |
| **Postcondición** | Consulta o cambio aplicado sin inventar IDs |
| **Reglas** | Usar filtros en servidor; no listar catálogos completos para filtrar en el LLM; en update/delete preferir `id` o búsqueda única; ante ambigüedad pedir más detalle |

### CU-24 Cotizar vía agente

| Campo | Detalle |
|-------|---------|
| **Actor** | Agente IA |
| **Flujo principal** | Crear cotización → registrar panel → registrar inversor → finalizar → generar PDF / enviar correo (según lo pedido) |
| **Postcondición** | Cotización gestionada de punta a punta por tool-calling |
| **Alternativas** | Error 404/400/500 → explicar al usuario y no reintentar de forma ciega |

---

## 8. Flujo de negocio principal (end-to-end)

**Nombre:** Generar y enviar cotización solar a un cliente

1. (Admin) Catálogos base listos: tarifas, productos, categorías, factores, servicios.
2. (Usuario) Registrar o actualizar cliente.
3. (Usuario / Agente) Crear cotización con datos del recibo.
4. Seleccionar panel.
5. Seleccionar inversor (manual o automático).
6. Ajustar productos/servicios si hace falta.
7. Finalizar cotización.
8. Descargar PDF y/o enviar por correo.
9. (Cliente final) Recibe la propuesta.

**Resultado de éxito:** Cliente recibe una cotización válida con montos y propuesta solar coherentes.

**Resultado de fallo típico:** Datos maestros incompletos, correo ausente, o selección de equipo inconsistente → se corrige en catálogo/cliente y se reintenta.

---

## 9. Matriz actor × caso de uso

| Caso de uso | Usuario | Admin | Agente IA | Cliente final |
|-------------|---------|-------|-----------|---------------|
| CU-01 Login | X | X | | |
| CU-02 Logout | X | X | | |
| CU-03 Consultar clientes | X | X | X | |
| CU-04 Crear cliente | X | X | X | |
| CU-05 Actualizar cliente | X | X | X | |
| CU-06 Eliminar cliente | X | X | X | |
| CU-07 Crear cotización | X | X | X | |
| CU-08 Seleccionar panel | X | X | X | |
| CU-09 Seleccionar inversor | X | X | X | |
| CU-10 Editar productos cotización | X | X | | |
| CU-11 Servicios cotización | X | X | | |
| CU-12 Finalizar cotización | X | X | X | |
| CU-13 Descargar PDF | X | X | X | |
| CU-14 Enviar correo | X | X | X | receptor |
| CU-15 Tarifas | | X | consulta/actualiza vía tools | |
| CU-16 Servicios catálogo | | X | consulta vía tools | |
| CU-17 Categorías | | X | | |
| CU-18 Productos | | X | X | |
| CU-19 Productos iniciales | | X | | |
| CU-20 Factores solares | | X | | |
| CU-21 Usuarios | | X | | |
| CU-22 Asistencia IA | X | X | | |
| CU-23 Tools catálogo | | | X | |
| CU-24 Cotizar vía agente | | | X | |

---

## 10. Prioridad sugerida

| Prioridad | Casos |
|-----------|--------|
| **Alta** | CU-01, CU-03, CU-04, CU-07, CU-08, CU-09, CU-12, CU-13, CU-14 |
| **Media** | CU-05, CU-06, CU-10, CU-11, CU-15, CU-18, CU-22, CU-23, CU-24 |
| **Baja / soporte** | CU-02, CU-16, CU-17, CU-19, CU-20, CU-21 |

---

## 11. Relación con entregables del proyecto

Este documento cubre el **caso de uso del sistema NexaEnergi** exigido en la documentación final del Proyecto 3:

- Usuarios objetivo: operativo, administrador y cliente final (receptor).
- Flujo completo de tareas: desde catálogos hasta envío de cotización.
- Extensión agentic: el Agente IA ejecuta el mismo dominio mediante tools serverless.
- Límites: no inventar IDs, filtros en servidor, confirmación en eliminaciones, correo obligatorio para envío.
