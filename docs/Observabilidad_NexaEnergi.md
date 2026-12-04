# Observabilidad, Logs y Auditoría — NexaEnergi

Documento del entregable **Observabilidad, Logs y Auditoría**.

**Plataforma cloud de referencia:** Azure Monitor / Application Insights / Microsoft Foundry Observe  
**Complemento de auditoría de negocio:** logs del backend Laravel (canal `agentes`)

---

## 1. Objetivo

Garantizar trazabilidad end-to-end del agente administrativo de NexaEnergi, midiendo:

- Rendimiento y fallos del **agente** (LLM / ReAct / tool-calling)
- Comportamiento de **Azure Functions** y la comunicación agente ↔ tools ↔ Sistema
- Errores de **backend** (API `/api/v1/agent`, PDF, correo, validaciones)

Sin un único panel: se usa una **capa por responsabilidad**, coherente con la arquitectura real.

---

## 2. Modelo de observabilidad (3 capas)

```mermaid
flowchart LR
    User[Vendedor_Chat]
    Orch[Laravel_Orquestador]
    Foundry[Azure_AI_Foundry_Agent]
    Func[Function_App_Tools]
    API[API_v1_agent]

    User --> Orch
    Orch --> Foundry
    Foundry --> Func
    Func --> API

    Foundry -. Seguimientos .-> Trace[Foundry_Observe_Traces]
    Func -. Secuencia_registro .-> LogsF[App_Insights_Log_Stream]
    API -. Canal_agentes .-> LogsB[storage_logs_agentes]
```

| Capa | Herramienta | Qué responde |
|------|-------------|--------------|
| **1. Agente** | Microsoft Foundry → **Observe → Seguimientos** | Rendimiento del agente, tokens, coste, duración, estados Completado / Erróneo |
| **2. Functions / comunicación** | Function App → **Secuencia de registro** (+ App Insights) | Invocaciones HTTP, Durable Task Hub, llamadas a Storage, errores de runtime de tools |
| **3. Backend** | Archivo de logs Laravel `agentes-*.log` (+ pantallas internas de rendimiento/acciones) | Request/response del API de agentes, validaciones, PDF/correo, fallos de negocio |

---

## 3. Capa 1 — Seguimientos del agente (Microsoft Foundry)

### 3.1 Dónde
Portal **Microsoft Foundry** → proyecto `Agentes_Serverless_Tools-proj` → **Observe → Seguimientos**.

### 3.2 Para qué se usa
Determinar **rendimiento** y **problemas del agente** (no del PHP ni de la Function App en detalle):

- Estado por traza: **Completado** / **Erróneo**
- Duración de la corrida (segundos)
- Tokens de entrada / salida
- Coste estimado
- Agente involucrado (`nexaenergi-agent-…`)
- Filtros por último día, estado, duración, tokens, coste

### 3.3 Lectura operativa
| Señal en Seguimientos | Interpretación |
|-----------------------|----------------|
| Completado + tokens > 0 | El LLM respondió; hay costo/latencia medibles |
| Erróneo + tokens = 0 | Fallo temprano (auth, endpoint, timeout, configuración) antes de consumir modelo |
| Duración alta (> ~5–10 s) | Posible multi-tool, cold start o respuesta larga |
| Coste acumulado | Base para FinOps |

### 3.4 Relación con el rubro del curso
Cubre:

- Logs del agente (trazas Foundry)
- Latencia de resolución a nivel turno
- Trazabilidad de corridas (id. de seguimiento, timestamps)
- Señales de éxito/fallo del ciclo ReAct en Azure

---

## 4. Capa 2 — Secuencia de registro (Azure Functions)

### 4.1 Dónde
Portal Azure → Function App **`func-nexaenergi-tools`** → **Supervisión → Secuencia de registro** (Log stream), con opción de registros de **App Insights**.

### 4.2 Para qué se usa
Monitorear **tools serverless** y la **comunicación** entre el agente (OpenAPI Actions) y el runtime de Functions / Durable:

- Arranque y lease del Task Hub Durable (`nexaenergitaskhub-…`)
- HTTP hacia Azure Storage (colas/blobs del hub)
- Invocaciones de functions HTTP (clients, quotes, workflows, …)
- Errores de sync, runtime Node, fallos al llamar Laravel

### 4.3 Lectura operativa
| Señal | Interpretación |
|-------|----------------|
| 200 OK en Storage / HTTP | Infra Durable y Functions sanas |
| Fallos al invocar tool | Revisar App Settings (`SISTEMA_API_URL`, token, `AzureWebJobsStorage`) |
| Ruido Verbose de lease/colas | Normal en Durable; filtrar nivel Information+ si se busca solo negocio |

### 4.4 Relación con el rubro
Cubre:

- Logs de tools
- Latencias / evidencia de invocación a nivel Function
- Tool-call a nivel infraestructura (éxito HTTP vs error de host)

`host.json` ya habilita sampling de Application Insights en la Function App.

---

## 5. Capa 3 — Logs del backend (Laravel / API agentes)

### 5.1 Dónde
- Archivo: `storage/logs/agentes-YYYY-MM-DD.log` (canal `agentes`, driver daily)
- Vista temporal (auth): `GET /temp/agentes-log`
- Complemento de producto: pantallas **Rendimiento** y **Acciones** del módulo agente (métricas/auditoría en BD)

### 5.2 Para qué se usa
**Prevenir y diagnosticar errores del backend** cuando el agente o las Functions “llegan” al Sistema:

- Cada `agentSuccess` / `agentError` registra `resultado`, `http_status`, `request`, `response`
- Validaciones 422 desde `AgentFormRequest`
- Casos PDF/correo, CRUD, ambigüedad de `buscar_*`, etc.

Ejemplo de entrada:

```text
[fecha] local.ERROR: ...CotizacionController@enviarCorreo
  resultado=error http_status=400
  request={cotizacion_id:1}
  response={message, errors}
```

### 5.3 Lectura operativa
| Señal | Interpretación |
|-------|----------------|
| `resultado=exito` | API respondió envelope success |
| `resultado=error` + 422 | Input inválido del agente/tool |
| `resultado=error` + 400/404/500 | Negocio, no encontrado, o excepción interna |
| Ausencia de log tras tool Foundry OK | Fallo entre Function y Laravel (revisar capa 2 + token/URL) |

### 5.4 Relación con el rubro
Cubre:

- Trazabilidad de **acciones y respuestas** a nivel API
- Base para **tool-call success rate** de negocio (junto a ejecuciones persistidas en BD)
- Auditoría operable sin depender solo del portal Azure

---

## 6. Mapeo a requisitos

| Requisito | Cómo se cubre en NexaEnergi |
|---------------------|-----------------------------|
| Logs del agente | Foundry **Seguimientos** |
| Logs de tools | Function App **Secuencia de registro** + App Insights |
| Latencia por tool / resolución | Duración en Seguimientos + tiempos en Log stream / App Insights |
| Tool-call success rate | Estados Completado/Erróneo (Foundry) + `resultado` en logs agentes + tablas de ejecuciones |
| Trazabilidad prompts / acciones / respuestas | Seguimientos (turno agente) + historial chat/BD + log `agentes` (I/O API) |
| Herramienta Azure Monitor / App Insights | Function App + (opcional) dashboards Monitor; Foundry Observe para el agente |

---

## 7. Flujo de diagnóstico recomendado

1. **El usuario reporta mal respuesta o fallo en chat**  
   → Abrir **Seguimientos**: ¿Completado o Erróneo? ¿tokens/duración?
2. **La traza muestra tool-call o error de Action**  
   → Abrir **Secuencia de registro** de `func-nexaenergi-tools`.
3. **La Function invocó Laravel o hay duda de negocio (PDF, correo, validación)**  
   → Revisar **`/temp/agentes-log`** o `storage/logs/agentes-*.log`.
4. **Correlacionar** por hora aproximada + `cotizacion_id` / operationId entre las tres capas.

---

## 8. KPIs observados (definición práctica)

| KPI | Fuente principal |
|-----|------------------|
| Task / turn success | % Completado en Seguimientos |
| Tool infra success | % invocaciones Function sin error en Log stream / App Insights |
| Tool negocio success | % `resultado=exito` en canal `agentes` |
| Latencia de turno | Columna Duración (s) en Seguimientos |
| Costo por turno | Coste estimado en Seguimientos |
| Errores manejados | Logs `error` en backend sin caída del orquestador |

Metas numéricas de referencia: ver caso de uso (punto 1) y estrategia de optimización (punto 10).

---

## 9. Límites y buenas prácticas

- **No** tratar Seguimientos como log de SQL/Laravel: es del agente Foundry.
- **No** usar solo Log stream para auditar cotizaciones: es infra Functions/Durable.
- Disco de Railway es efímero: los PDF en storage pueden perderse tras redeploy; los logs `agentes` también pueden rotar — exportar evidencia para entregables.
- Redactar secretos: el canal `agentes` sanitiza claves sensibles en tools Azure del chat; no pegar tokens en capturas del documento final.
- Rutas `/temp/*` son de depuración; retirarlas o protegerlas en producción endurecida.

---

## 10. Cumplimiento del rubro (paso 11)

| Elemento | Estado |
|----------|--------|
| Logs del agente | Sí — Foundry Seguimientos |
| Logs de tools | Sí — Secuencia de registro / App Insights |
| Latencias | Sí — duración Foundry + telemetría Functions |
| Tool-call success | Sí — estados Foundry + logs/BD backend |
| Trazabilidad | Sí — tres capas correlacionables por tiempo |
| Azure Monitor / App Insights | Sí — Function App (+ Observe Foundry) |

---

## 11. Relación con otros entregables

- Arquitectura: `docs/Arquitectura_NexaEnergi.md`  
- Tools / Functions: `docs/Tools_NexaEnergi.md`, `docs/Workflows_NexaEnergi.md`  
- CI/CD: despliegue de Functions y orquestador (`docs/CICD_NexaEnergi.md`)  
- Optimización: tokens/costo/latencia (`docs/Estrategia_Optimizacion_NexaEnergi.md`)  
