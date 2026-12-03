# Selección del Modelo e Infraestructura — NexaEnergi

Documento del entregable **Selección del Modelo + Requerimientos de Infraestructura**.

---

## 1. Objetivo del modelo

El LLM debe:

- Entender solicitudes en lenguaje natural del vendedor (clientes, tarifas, cotizaciones).
- Decidir cuándo responder en texto y cuándo invocar tools (function calling).
- Encadenar varias tools en un flujo ReAct (panel → inversor → finalizar → PDF/correo).
- Mantener costo y latencia bajos para uso operativo diario.

---

## 2. Modelo seleccionado

| Campo | Valor |
|-------|--------|
| **Proveedor** | Azure OpenAI / Azure AI Foundry |
| **Modelo seleccionado** | **GPT-4.1-mini** |
| **Modalidad** | Managed (no self-hosted) |
| **Capacidad clave** | Tool-calling nativo + buen razonamiento para flujos de negocio |
| **Uso en la solución** | Cerebro del Agente NexaBot (capa de inteligencia) |

> En el diagrama de arquitectura la capa de inteligencia se representa como *Agente Azure AI Foundry* con un modelo de la familia *mini* (despliegue productivo: GPT-4.1-mini).

---

## 3. Justificación

### 3.1 Capacidad de razonamiento

- Suficiente para decidir tool vs respuesta directa.
- Capaz de reunir campos antes de create/update y desambiguar cuando el API devuelve varios matches.
- Adecuado para el dominio NexaEnergi (catálogos + cotización multi-paso) sin requerir un modelo “full” en cada turno.

### 3.2 Soporte de tool-calling

- Compatible con el contrato OpenAPI de tools (`AgentesNode/instruction.json`).
- Azure AI Foundry orquesta las llamadas a Azure Functions a partir del schema.
- El orquestador Laravel solo envía el mensaje del usuario y normaliza la respuesta; el modelo decide los `operationId`.

### 3.3 Velocidad y costo

Precios de referencia (USD, Global Standard Azure OpenAI) por **1K tokens**:

| Modelo | Entrada | Salida | Rol en la decisión |
|--------|---------|--------|--------------------|
| GPT-4o | $0.00250 | $0.01000 | Mayor capacidad, mayor costo |
| GPT-4o-mini | $0.00015 | $0.00060 | Muy económico; menor margen de razonamiento |
| **GPT-4.1-mini (elegido)** | **$0.00040** | **$0.00160** | Equilibrio costo / calidad / tools |

Se eligió GPT-4.1-mini porque:

1. Es **órdenes de magnitud más barato** que GPT-4o en entrada/salida.
2. Ofrece mejor margen de calidad que un mini “puro” más agresivo cuando hay tool chains.
3. Combinado con la optimización de instrucciones y filtros en backend, el costo por turno típico queda en fracciones de centavo (ver `Estrategia_Optimizacion_NexaEnergi.md`).

### 3.4 Latencia esperada

| Tipo de turno | Orden de magnitud observado |
|---------------|-----------------------------|
| Saludo / texto sin tools | ~2–4 s |
| 1 tool call ligera (filtros + limit) | ~3–6 s |
| 2 tool calls encadenadas (buscar + cotizaciones) | ~4–6 s por respuesta |

### 3.5 Riesgos y restricciones

| Riesgo | Mitigación |
|--------|------------|
| Rate limit (HTTP 429) al saturar el deployment | Reducir tokens por turno; no listar catálogos completos; límite de tools |
| Alucinación de IDs | Regla: no inventar IDs; usar `buscar_*` o IDs devueltos por el API |
| Ambigüedad (varios matches) | API 400 + pedir criterio más específico al usuario |
| Modelo mini insuficiente en tareas muy complejas | Propuesta futura *small-first* con fallback a modelo grande (no implementada) |
| Dependencia del proveedor cloud | Azure managed: menos ops de GPU, pero acoplamiento a cuota/región |

---

## 4. Alternativas evaluadas

### 4.1 LLMs gestionados

| Opción | Pros | Contras | Decisión |
|--------|------|---------|----------|
| **Azure OpenAI GPT-4.1-mini** | Tool-calling, costo bajo, integrado a Foundry | Cuotas por deployment | **Seleccionado** |
| Azure OpenAI GPT-4o | Mejor razonamiento | 5–10× más caro en tokens | Reservado como posible fallback futuro |
| GPT-4o-mini | Muy barato | Menor margen en cadenas largas | Alternativa viable; no es el deployment actual |
| AWS Bedrock / Vertex | Ecosistema multi-cloud | Fuera del stack Azure ya adoptado | Descartado por alineación infra |

### 4.2 Open-source self-hosted (Llama 3, Mistral, Qwen, Gemma)

| Pros | Contras | Decisión |
|------|---------|----------|
| Control total, sin costo por token del vendor | GPU, ops, hardening, menor madurez de tool-calling enterprise | **Descartado** para este proyecto |

El proyecto prioriza **time-to-value**, integración con Azure Functions/Foundry y observabilidad managed.

---

## 5. Requerimientos de infraestructura asociados al modelo

| Componente | Requisito |
|------------|-----------|
| Azure AI Foundry / Agent | Endpoint del agente, API version, identidad Entra ID |
| Autenticación | OAuth2 client credentials (`tenant_id`, `client_id`, `client_secret`, scope `https://ai.azure.com/.default`) |
| Orquestador | Laravel (`AzureAgentService`) con `conversation_id` para memoria de hilo |
| Tools | Azure Functions publicadas + OpenAPI registrado en el agente |
| Backend de negocio | API Laravel `v1/agent` (clientes, productos, tarifas, cotizaciones) |
| Observabilidad | Tokens entrada/salida/totales y estado por mensaje en BD local |

---

## 6. Relación con *small-first* (propuesta)

Hoy hay **un solo deployment** (GPT-4.1-mini).  
La propuesta *small-first* (documentada en la estrategia de optimización) contempla enrutar tareas simples al mini y escalar a un modelo mayor solo cuando falle o la tarea sea multi-step compleja. **No está implementada** en el runtime actual.

---

## 7. Conclusión

Se selecciona **GPT-4.1-mini en Azure AI Foundry** por el balance entre:

- tool-calling nativo,
- razonamiento suficiente para ReAct en cotizaciones,
- costo por 1K tokens competitivo,
- latencia aceptable tras optimizar instrucciones y backend.

Documentos relacionados: `Arquitectura_NexaEnergi.md`, `Patron_Agentic_NexaEnergi.md`, `Estrategia_Optimizacion_NexaEnergi.md`.
