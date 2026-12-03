# Arquitectura Lógica del Sistema de Agentes — NexaEnergi

Documento del entregable **Arquitectura de la Solución** (Proyecto 3).

---

## 1. Visión general

NexaEnergi combina:

- una **aplicación Laravel** (cotizador + chat del vendedor),
- un **agente en Azure AI Foundry** con tool-calling,
- **Azure Functions** como tools serverless (OpenAPI),
- y el **API de negocio** del mismo Sistema.

El flujo lógico es:

**Usuario → Orquestador → LLM (Reason) → Tool(s) → Backend → Observe → LLM → Usuario**

---

## 2. Diagrama por dominios

![Arquitectura NexaEnergi — capas y flujo ReAct](assets/arquitectura_nexaenergi.png)

El diagrama organiza la solución en **cinco dominios** visibles:

1. Capa de interacción  
2. Capa de aplicación  
3. Capa de inteligencia  
4. Capa de herramientas y backend  
5. Gobernanza  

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
| Reason | Decisión interna del agente | ¿Necesita herramienta? |
| Respuesta en texto | Camino “No” | Contesta al chat sin tool |
| Act — Tool Call JSON | Camino “Sí” | Invoca tools OpenAPI |

Aquí vive el patrón **ReAct**: Reason decide; Act dispara la tool.

### 3.4 Capa de herramientas y backend

| Componente | Tecnología | Responsabilidad |
|------------|------------|-----------------|
| Azure Functions — OpenAPI Tools | Node (`AgentesNode`) | Proxy serverless de cada `operationId` |
| API Laravel — Sistema NexaEnergi | Routes `api/v1/agent` | CRUD/consultas de clientes, productos, tarifas, servicios, cotizaciones |
| Observe | Resultado / datos / errores | Devuelve el sobre `{ success, message, data\|errors }` al agente |

El agente **no** escribe en BD directamente: siempre pasa por Functions → API.

### 3.5 Gobernanza

| Componente | Responsabilidad |
|------------|-----------------|
| Guardrails — validaciones y control | Supervisa la capa de inteligencia y valida el uso de herramientas/backend |

- **Supervisión** → capa de inteligencia (políticas del agente, no romper system prompt, confirmaciones en delete).  
- **Validación** → capa de tools/backend (contratos, errores tipados, criterios `buscar_*` unívocos).

---

## 4. Flujo extremo a extremo

1. El vendedor escribe en el **Chat Web Laravel**.  
2. El **Orquestador** recupera/crea memoria (`conversation_id`) y llama a Foundry.  
3. El **Agente** razona:
   - si no necesita tool → responde texto;
   - si necesita tool → emite **Tool Call JSON**.  
4. **Azure Functions** ejecuta la tool y llama al **API Laravel**.  
5. El resultado entra a **Observe** y regresa al agente.  
6. El agente cierra con texto natural hacia el chat.  
7. **Guardrails** supervisan/validan a lo largo del ciclo.

---

## 5. Mapa de componentes de software

| Capa | Artefactos principales |
|------|------------------------|
| Interacción | `resources/views/azure/asistencia.blade.php`, `public/js/azure/agent_chat.js` |
| Aplicación | `app/Services/Azure/*`, `app/Http/Controllers/Azure/AgentController.php`, modelos de conversación/mensaje/ejecución |
| Inteligencia | Agente en Azure AI Foundry + deployment del modelo |
| Tools | `AgentesNode/src/functions/*.js`, `AgentesNode/instruction.json` |
| Backend negocio | `routes/api.php` (`v1/agent`), controllers `App\Http\Controllers\Agentes\*` |
| Gobernanza | Reglas en OpenAPI, validaciones FormRequest, políticas de no reintento / confirmación |

---

## 6. Contratos entre capas

| Desde → Hacia | Contrato |
|---------------|----------|
| Chat → Orquestador | HTTP autenticado: mensaje + `conversation_id` |
| Orquestador → Foundry | API del agente (OAuth2 Entra ID) |
| Foundry → Functions | Tool call según OpenAPI (`operationId`, params/body) |
| Functions → API Laravel | REST JSON `v1/agent/...` |
| API → Functions → Foundry | Envelope `success`, `message`, `data\|errors` |
| Foundry → Chat | Texto natural (+ metadatos de tools para UI/auditoría) |

---

## 7. Decisiones de arquitectura

| Decisión | Motivo |
|----------|--------|
| Tools como Azure Functions | Cumple el requisito serverless; desacopla el agente del monolito |
| OpenAPI como contrato único | El LLM y Functions comparten el mismo schema (`instruction.json`) |
| API agent dedicada en Laravel | Filtros, `limit`, `buscar_*` y respuestas tipadas para el agente |
| Memoria dual (Azure + BD local) | Continuidad de hilo + observabilidad propia |
| Un solo agente (no multi-agent) | Dominio acotado (cotización solar); menor complejidad operativa |
| Guardrails transversales | Seguridad/control sin mezclar reglas de negocio en la UI |

---

## 8. Relación con el flujo de negocio

La arquitectura agentic se apoya en el Sistema NexaEnergi ya existente (catálogos y cotizaciones web). El agente **reutiliza** esa capacidad vía API; no duplica la lógica de cálculo/PDF.

| Canal | Cómo cotiza |
|-------|-------------|
| UI clásica | Inicio → Paneles → Inversores → Cotización → PDF/correo |
| Agente | Mismas operaciones vía tools (`crear_cotizacion`, `registrar_panel_*`, etc.) |

---

## 9. Conclusión

La arquitectura de NexaEnergi separa claramente **interacción**, **orquestación/memoria**, **inteligencia ReAct**, **tools serverless + API** y **gobernanza**, permitiendo que el vendedor opere el cotizador en lenguaje natural con trazabilidad y control.

Documentos relacionados: `Modelo_NexaEnergi.md`, `Patron_Agentic_NexaEnergi.md`, `Tools_NexaEnergi.md`, `Estrategia_Optimizacion_NexaEnergi.md`.
