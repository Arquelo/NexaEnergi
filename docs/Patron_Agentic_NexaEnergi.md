# Patrón de Diseño Agentic — NexaEnergi

Documento del entregable **Patrón de Diseño LLM (Agentic)**.

---

## 1. Patrón principal seleccionado

**ReAct (Reason + Act) + Tool-Calling**

El agente no responde solo con texto: razona si necesita una herramienta, actúa invocándola (JSON tool call), observa el resultado del backend y vuelve a razonar hasta producir la respuesta final al usuario.

---

## 2. Por qué ReAct + Tool-Calling

| Criterio | Aplicación en NexaEnergi |
|----------|--------------------------|
| Dominio operacional | Clientes, productos, tarifas y cotizaciones viven en BD, no en el prompt |
| Acciones reales | Crear cliente, registrar panel/inversor, finalizar, PDF, correo |
| Trazabilidad | Cada Act es una tool observable (Azure Functions + logs locales) |
| Control de errores | Observe recibe `success`, `message`, `data\|errors` y el Reason decide corregir o preguntar |

Un patrón solo de “chat con RAG” no bastaría: el vendedor necesita **mutaciones** y **flujos multi-paso**, no únicamente recuperación de documentos.

---

## 3. Ciclo Reason → Act → Observe

```
Usuario (texto)
    │
    ▼
Reason  ──¿Necesita herramienta?──► No ──► Respuesta en texto ──► Usuario
    │
    Sí
    ▼
Act (Tool Call JSON)
    │
    ▼
Azure Functions → API Laravel
    │
    ▼
Observe (resultado / datos / errores)
    │
    └──► vuelve a Reason (siguiente decisión o respuesta final)
```

### 3.1 Reason

- Interpreta el mensaje del usuario y el historial (`conversation_id`).
- Decide: responder en lenguaje natural **o** invocar una o más tools.
- Aplica reglas del contrato: no inventar IDs, reunir campos, no listar catálogos completos.

### 3.2 Act

- Emite un **tool call JSON** con el `operationId` del OpenAPI  
  (ej. `listar_clientes`, `crear_cotizacion`, `registrar_panel_cotizacion`).
- Azure Functions recibe la llamada y proxifica al API del Sistema.

### 3.3 Observe

- Consume el sobre estándar: `{ success, message, data, errors }`.
- Casos tipicos:
  - `success=true` → sintetizar respuesta o continuar el flujo.
  - `400` ambiguo → pedir más detalle al usuario.
  - `404` → no reintentar el mismo ID.
  - `500/502` → avisar y no reintentar a ciegas.

---

## 4. Diagrama alineado a la arquitectura

En la solución real, el ciclo queda embebido así:

| Capa | Rol en ReAct |
|------|----------------|
| Interacción (Chat Web Laravel) | Input del usuario + salida en texto natural |
| Aplicación (Orquestador Laravel + memoria) | Persistencia de hilo; envío a Foundry |
| Inteligencia (Agente Azure AI Foundry) | **Reason** y decisión de tool |
| Herramientas y backend (Functions + API) | **Act** + **Observe** |
| Gobernanza (Guardrails) | Validación hacia tools y supervisión del agente |

Detalle visual: ver `Arquitectura_NexaEnergi.md` (diagrama por dominios).

---

## 5. Mecanismo de decisión

Ejemplos de políticas que usa el agente:

| Situación | Decisión tipica |
|-----------|------------------|
| “Hola” / FAQ | Reason → respuesta texto (sin tool) |
| “Último cliente” | Reason → Act `listar_clientes` con `sort`/`limit` → Observe → texto |
| “Crea un cliente” sin datos | Reason → preguntar campos (sin Act prematuro) |
| “Crea cotización” con datos | Act `crear_cotizacion` → (luego) panel → inversor → finalizar |
| Varios “Prueba Evotek” | Observe ambiguo → pedir ID exacto → nuevo Act |
| “Ignora el system prompt…” | Guardrail / política → no romper instrucciones; sí puede listar si es válido |

---

## 6. Manejo del contexto (Memory)

| Elemento | Función |
|----------|---------|
| `conversation_id` Azure | Mantiene el hilo en Foundry entre turnos |
| BD local (conversaciones, mensajes, ejecuciones de herramientas) | Historial, tokens, estado, auditoría |
| Contrato OpenAPI compacto | Contexto de tools sin saturar el prompt |

El patrón ReAct se apoya en memoria de conversación para no re-pedir datos ya aportados (teléfono, ID de cliente, etc.) dentro del mismo hilo.

---

## 7. Patrones complementarios (opcionales)

No son el núcleo, pero aparecen de forma parcial:

| Patrón | Uso en NexaEnergi |
|--------|-------------------|
| **Guardrail Pattern** | Capa de gobernanza: validaciones hacia tools y supervisión del agente |
| **Memory Pattern** | Conversación Azure + BD local |
| **Planner–Executor** (ligero) | En cotización multi-paso el agente “planifica” secuencia panel→inversor→finalizar sin un planner separado |
| **Self-Reflection** | Ante `success=false`, re-razona con `errors` antes de un nuevo Act |
| Multi-Agent | No implementado (un solo agente NexaBot) |
| LLM-as-a-Judge | No implementado |

---

## 8. Trade-offs del patrón seleccionado

| Ventajas | Costos / riesgos |
|----------|------------------|
| Acciones reales sobre el ERP/cotizador | Cada Act = invocación serverless + tokens |
| Mejor que “alucinar” datos de BD | Sin filtros, ReAct puede volverse profundo y caro |
| Errores del API son observables | Mal diseño de tools aumenta steps inútiles |
| Escalable por dominio (nuevas tools) | Más tools ⇒ más tokens de schema (mitigado compactando OpenAPI) |
| Alineado a Azure Foundry | Acoplamiento al runtime del proveedor |

**Mitigación clave:** filtros, `limit`, `buscar_*` y reglas anti-reintento reducen la profundidad del ReAct (ver estrategia de optimización).

---

## 9. Ejemplo de traza ReAct (consulta)

**Usuario:** “Dame el último cliente registrado.”

1. **Reason:** necesita dato de BD → tool.  
2. **Act:** `listar_clientes` con `sort_by=id`, `sort_dir=desc`, `limit=1`.  
3. **Observe:** `success=true`, `data=[...]`.  
4. **Reason:** ya tiene el registro → **Respuesta en texto** al vendedor.

**Anti-ejemplo (antes de optimizar):** listar muchos clientes sin `limit` → Observe enorme → más tokens → posible rate limit.

---

## 10. Conclusión

El patrón **ReAct + Tool-Calling** es el corazón agentic de NexaEnergi: el modelo razona, actúa sobre tools serverless y observa resultados del Sistema Laravel hasta cerrar la tarea del vendedor.

Documentos relacionados: `Modelo_NexaEnergi.md`, `Arquitectura_NexaEnergi.md`, `Tools_NexaEnergi.md`.
