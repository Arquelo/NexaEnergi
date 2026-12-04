# Arquitectura Lógica del Sistema de Agentes — NexaEnergi

Documento del entregable **Arquitectura de la Solución** (Proyecto 3).

---

## 1. Visión general

NexaEnergi combina:

- una **aplicación Laravel** (cotizador + chat del vendedor),
- un **agente en Azure AI Foundry** con tool-calling,
- **Azure Functions** como tools serverless (OpenAPI),
- un **Workflow Orchestrator** (Durable Functions) para el cierre multi-paso de cotización,
- el **API de negocio** del mismo Sistema,
- y **Logging + Monitoring** en tres capas (Foundry, Functions, Laravel).

El flujo lógico es:

**Usuario → Orquestador → LLM (Reason) → Tool(s) / Workflow → Backend → Observe → LLM → Usuario**  
*(en paralelo: Logging + Monitoring captura trazas en Foundry, Functions y Laravel)*

---

## 2. Diagrama por dominios

![Arquitectura NexaEnergi — capas, ReAct, Workflows y Observabilidad](assets/arquitectura_nexaenergi.png)

El diagrama organiza la solución en **seis dominios** visibles:

1. Capa de interacción  
2. Capa de aplicación  
3. Capa de inteligencia  
4. Capa de herramientas, workflow y backend  
5. Gobernanza  
6. Observabilidad (Logging + Monitoring)

---

## 3. Capas (dominios)

### 3.1 Capa de interacción

| Componente | Tecnología | Responsabilidad |
|------------|------------|-----------------|
| Vendedor — Chat Web | Laravel (UI Asistencia IA) | Captura el mensaje del usuario y muestra la respuesta en lenguaje natural |

**Entrada hacia aplicación:** `input` + `conversation_id`  
**Salida desde inteligencia:** texto natural

### 3.2 Capa de aplicación

| Componente | Tecnología | Responsabilidad |
|------------|------------|-----------------|
| Orquestador — Sistema | Laravel (`AzureAgentService`, controllers Azure) | Autentica, envía el mensaje al agente Foundry y normaliza la respuesta |
| Memory | Conversación Azure + BD local | Mantiene el hilo (`conversation_id`) y audita mensajes / tools / tokens |

La memoria local permite historial, métricas (tokens, latencia, estado) y trazabilidad sin depender solo del proveedor.

### 3.3 Capa de inteligencia

| Componente | Tecnología | Responsabilidad |
|------------|------------|-----------------|
| Agente | Azure AI Foundry + modelo mini (GPT-4.1-mini) | Cerebro del sistema agentic |
| Reason | Decisión interna del agente | ¿Necesita herramienta o workflow? |
| Respuesta en texto | Camino “No” | Contesta al chat sin tool |
| Act — Tool Call JSON | Camino “Sí” | Invoca tools OpenAPI o inicia un workflow |

Aquí vive el patrón **ReAct**: Reason decide; Act dispara la tool o el orquestador durable.

### 3.4 Capa de herramientas, workflow y backend

| Componente | Tecnología | Responsabilidad |
|------------|------------|-----------------|
| Azure Functions — OpenAPI Tools | Node (`AgentesNode`) | Proxy serverless de cada `operationId` (CRUD/consultas) |
| Workflow Orchestrator | Azure Durable Functions | Orquesta el cierre de cotización en pasos: finalizar → generar PDF → enviar correo |
| API Laravel — Sistema NexaEnergi | Routes `api/v1/agent` | CRUD/consultas de clientes, productos, tarifas, servicios, cotizaciones; PDF y mail |
| Observe | Resultado / datos / errores | Devuelve el sobre `{ success, message, data\|errors }` al agente |

El agente **no** escribe en BD directamente: siempre pasa por Functions (tool o workflow) → API.

**Workflow Orchestrator (cierre de cotización)**

| Aspecto | Detalle |
|---------|---------|
| Entrada tipica | Tool de inicio / status del workflow de cierre (`closeQuote`) |
| Actividades | Finalizar cotización → asegurar PDF en disco → enviar correo |
| Por que Durable | El cierre es multi-paso, con I/O (PDF/mail) y necesita estado/reintentos sin bloquear el chat |
| Salida a Observe | Estado del orchestration + resultado de cada actividad |

Detalle operativo: `Workflows_NexaEnergi.md`.

### 3.5 Gobernanza

| Componente | Responsabilidad |
|------------|-----------------|
| Guardrails — validaciones y control | Supervisa la capa de inteligencia y valida el uso de herramientas/backend |

- **Supervisión** → capa de inteligencia (políticas del agente, no romper system prompt, confirmaciones en delete).  
- **Validación** → capa de tools/workflow/backend (contratos, errores tipados, criterios `buscar_*` unívocos).

### 3.6 Observabilidad — Logging + Monitoring

| Fuente | Qué se observa | Dónde |
|--------|----------------|-------|
| Azure AI Foundry | Threads, tool calls, tokens, latencia del agente | Portal Foundry → **Seguimientos** |
| Azure Functions | Invocaciones HTTP, orquestaciones Durable, fallos de activity | **Log stream** / Application Insights |
| Laravel (Sistema) | Canal de agentes, correos, PDF, envelope API | `storage/logs/agentes.log` (+ rutas temp de diagnóstico) |

Logging + Monitoring **no** altera el flujo ReAct: es un plano transversal que alimenta operación, pruebas y post-mortem.

Detalle operativo: `Observabilidad_NexaEnergi.md`.

---

## 4. Flujo extremo a extremo

1. El vendedor escribe en el **Chat Web Laravel**.  
2. El **Orquestador** recupera/crea memoria (`conversation_id`) y llama a Foundry.  
3. El **Agente** razona:
   - si no necesita tool → responde texto;
   - si necesita tool CRUD → emite **Tool Call JSON** hacia Azure Functions;
   - si necesita cierre multi-paso → inicia el **Workflow Orchestrator** (Durable).  
4. **Functions** (tool o workflow) llama al **API Laravel**.  
5. El resultado entra a **Observe** y regresa al agente.  
6. El agente cierra con texto natural hacia el chat.  
7. **Guardrails** supervisan/validan a lo largo del ciclo.  
8. **Logging + Monitoring** registra en Foundry, Log stream y `agentes.log` en paralelo.

---

## 5. Mapa de componentes de software

| Capa | Artefactos principales |
|------|------------------------|
| Interacción | `resources/views/azure/asistencia.blade.php`, `public/js/azure/agent_chat.js` |
| Aplicación | `app/Services/Azure/*`, `app/Http/Controllers/Azure/AgentController.php`, modelos de conversación/mensaje/ejecución |
| Inteligencia | Agente en Azure AI Foundry + deployment del modelo |
| Tools | `AgentesNode/src/functions/*.js`, `AgentesNode/instruction.json` |
| Workflow | Durable starters/orchestrators/activities (`workflow*`), `host.json` (`durableTask`) |
| Backend negocio | `routes/api.php` (`v1/agent`), controllers `App\Http\Controllers\Agentes\*`, PDF/mail services |
| Gobernanza | Reglas en OpenAPI, validaciones FormRequest, políticas de no reintento / confirmación |
| Observabilidad | Foundry Seguimientos, Function Log stream / App Insights, canal Laravel `agentes` |

---

## 6. Contratos entre capas

| Desde → Hacia | Contrato |
|---------------|----------|
| Chat → Orquestador | HTTP autenticado: mensaje + `conversation_id` |
| Orquestador → Foundry | API del agente (OAuth2 Entra ID) |
| Foundry → Functions | Tool call según OpenAPI (`operationId`, params/body) |
| Foundry → Workflow Orchestrator | Start / status del cierre durable (`closeQuote`) |
| Functions / Workflow → API Laravel | REST JSON `v1/agent/...` (incluye PDF y correo) |
| API → Functions → Foundry | Envelope `success`, `message`, `data\|errors` |
| Foundry → Chat | Texto natural (+ metadatos de tools para UI/auditoría) |
| Capas → Logging + Monitoring | Trazas Foundry, logs Functions, canal `agentes.log` |

---

## 7. Decisiones de arquitectura

| Decisión | Motivo |
|----------|--------|
| Tools como Azure Functions | Cumple el requisito serverless; desacopla el agente del monolito |
| OpenAPI como contrato único | El LLM y Functions comparten el mismo schema (`instruction.json`) |
| Workflow Orchestrator (Durable) | El cierre finalizar→PDF→correo es multi-paso y necesita estado/reintentos |
| API agent dedicada en Laravel | Filtros, `limit`, `buscar_*` y respuestas tipadas para el agente |
| Memoria dual (Azure + BD local) | Continuidad de hilo + observabilidad propia |
| Un solo agente (no multi-agent) | Dominio acotado (cotización solar); menor complejidad operativa |
| Guardrails transversales | Seguridad/control sin mezclar reglas de negocio en la UI |
| Logging + Monitoring en 3 capas | Cobertura del agente, del runtime serverless y del backend Laravel |

---

## 8. Relación con el flujo de negocio

La arquitectura agentic se apoya en el Sistema NexaEnergi ya existente (catálogos y cotizaciones web). El agente **reutiliza** esa capacidad vía API; no duplica la lógica de cálculo/PDF.

| Canal | Cómo cotiza |
|-------|-------------|
| UI clásica | Inicio → Paneles → Inversores → Cotización → PDF/correo |
| Agente | Mismas operaciones vía tools (`crear_cotizacion`, `registrar_panel_*`, etc.) |
| Agente (cierre) | Workflow Durable: finalizar cotización → PDF → correo |

---

## 9. Conclusión

La arquitectura de NexaEnergi separa **interacción**, **orquestación/memoria**, **inteligencia ReAct**, **tools + Workflow Orchestrator + API**, **gobernanza** y **Logging + Monitoring**, permitiendo que el vendedor opere el cotizador en lenguaje natural con trazabilidad y control de punta a punta.

Documentos relacionados: `Modelo_NexaEnergi.md`, `Patron_Agentic_NexaEnergi.md`, `Tools_NexaEnergi.md`, `Workflows_NexaEnergi.md`, `Observabilidad_NexaEnergi.md`, `Estrategia_Optimizacion_NexaEnergi.md`.
