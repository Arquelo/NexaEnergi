# Workflows Serverless (Azure Durable Functions) — NexaEnergi

Documento del entregable **Administración de Workflows** (Proyecto 3 — paso 8).

---

## 1. Objetivo

Orquestar el **cierre de cotización** de forma confiable (orden fijo, reintentos, estado consultable) con **Azure Durable Functions**, integrado al agente vía tool-calling OpenAPI.

El agente (ReAct) sigue armando la cotización con tools CRUD. El workflow cubre el tramo rígido:

**finalizar → generar PDF → enviar correo**

---

## 2. Diagrama del workflow

```mermaid
sequenceDiagram
    participant Agent as AzureAgent
    participant Starter as startCloseQuoteWorkflow
    participant Orch as closeQuoteOrchestrator
    participant Act as Activities
    participant API as Laravel_api_v1_agent

    Agent->>Starter: POST /api/workflows/quotes/{id}/close
    Starter->>Orch: startNew quoteId
    Orch->>Act: finalizeQuoteActivity
    Act->>API: POST /cotizaciones/{id}/finalizar
    API-->>Act: success envelope
    Orch->>Act: generatePdfActivity withRetry
    Act->>API: POST /cotizaciones/{id}/pdf
    Orch->>Act: sendEmailActivity withRetry
    Act->>API: POST /cotizaciones/{id}/enviar-correo
    Orch-->>Starter: output
    alt Completado antes de 45s
        Starter-->>Agent: 200 success + output
    else Aun Running
        Starter-->>Agent: 202 instanceId
        Agent->>Starter: GET /api/workflows/instances/{instanceId}
        Starter-->>Agent: runtimeStatus + output
    end
```

Flujo lógico resumido:

```text
Usuario → Chat Laravel → Azure Foundry (ReAct)
  → tool iniciar_cierre_cotizacion
       → Durable Orchestrator
            → Activity finalize → Laravel
            → Activity PDF (retry) → Laravel
            → Activity email (retry) → Laravel
  → (si 202) tool obtener_estado_workflow
→ Respuesta al vendedor
```

---

## 3. Componentes implementados (AgentesNode)

| Archivo | Rol |
|---------|-----|
| `src/functions/workflowActivities.js` | Activities HTTP → Laravel |
| `src/functions/workflowOrchestrators.js` | `closeQuoteOrchestrator` |
| `src/functions/workflowStarters.js` | `POST .../workflows/quotes/{id}/close` |
| `src/functions/workflowStatus.js` | `GET .../workflows/instances/{instanceId}` |
| `host.json` | `extensions.durableTask` + hub `NexaEnergiTaskHub` |

Tools HTTP existentes (`finalizar_cotizacion`, `generar_pdf_cotizacion`, `enviar_correo_cotizacion`) **se conservan** para debug y recuperación. El OpenAPI instruye al LLM a **preferir** el workflow para “cerrar y enviar”.

### 3.1 Contrato de respuesta (envelope)

```json
{
  "success": true,
  "message": "...",
  "data": {
    "instanceId": "...",
    "runtimeStatus": "Completed|Running|Failed|...",
    "output": { "quoteId": 1, "finalize": {}, "pdf": {}, "email": {} },
    "error": null
  }
}
```

- **200** — Completado  
- **202** — En progreso (usar `obtener_estado_workflow`)  
- **4xx/5xx** — Error de entrada o workflow fallido  

### 3.2 operationIds (OpenAPI)

| operationId | Ruta |
|-------------|------|
| `iniciar_cierre_cotizacion` | `POST /api/workflows/quotes/{id}/close` |
| `obtener_estado_workflow` | `GET /api/workflows/instances/{instanceId}` |

Spec: `AgentesNode/instruction.json` (v1.2.0).  
Labels UI: `Sistema/config/agent.php`.

---

## 4. Manejo de errores

| Capa | Comportamiento |
|------|----------------|
| Activity | Si Laravel responde HTTP error o `success: false`, la activity **lanza** error |
| Orchestrator | Detiene la cadena; instancia queda `Failed` |
| PDF | `RetryOptions`: 3 intentos, backoff desde 5s |
| Correo | `RetryOptions`: **2** intentos (mitiga reenvíos duplicados) |
| Starter | Espera hasta ~45s; si no termina → `202` + `instanceId` |
| Agente | Ante `Failed`: explicar `data.error`; no reintentar el mismo cierre a ciegas |

**Nota de idempotencia:** reintentar el activity de correo puede reenviar el mail. Por eso el máximo de intentos es bajo. Finalizar y PDF suelen ser más seguros de reintentar.

---

## 5. Integración desde el agente

1. El vendedor pide cerrar/enviar una cotización (con `id` conocido).  
2. El LLM llama `iniciar_cierre_cotizacion`.  
3. Si `runtimeStatus=Completed`, resume PDF/correo al usuario.  
4. Si `202`, llama `obtener_estado_workflow` con `instanceId`.  
5. No debe encadenar a mano finalize + pdf + email salvo recuperación manual.

Tras desplegar Functions, hay que **actualizar la Action OpenAPI** en Azure AI Foundry con el `instruction.json` nuevo (ver checklist §8).

---

## 6. Requisitos de infraestructura

### 6.1 AzureWebJobsStorage (obligatorio)

Durable **no funciona** sin cuenta de Storage.

| Entorno | Configuración |
|---------|----------------|
| Azure Function App | App Setting `AzureWebJobsStorage` (suele crearse con la app) |
| Local (`func start`) | `local.settings.json` → `"AzureWebJobsStorage": "UseDevelopmentStorage=true"` + **Azurite** |
| Docker Compose | Variable `AZURE_WEBJOBS_STORAGE` en `.env.docker` (connection string a Azurite/Storage). Ver `.env.docker.example` |

Plantilla: `AgentesNode/local.settings.json.example`.

### 6.2 Secrets existentes

Sin cambios de contrato: `SISTEMA_API_URL`, `SISTEMA_API_TOKEN` (activities usan el mismo `sistemaClient`).

---

## 7. Cómo probar

### Local

```bash
# Terminal: Azurite (o Storage Emulator)
azurite

cd AgentesNode
# Copiar example → local.settings.json y completar SISTEMA_API_* + AzureWebJobsStorage
npm start
```

```http
POST http://localhost:7071/api/workflows/quotes/1/close
GET  http://localhost:7071/api/workflows/instances/{instanceId}
```

### Azure

Tras push a `main` (CI/CD Functions), probar las mismas rutas en el host de la Function App. Luego smoke con el chat del agente: *“Finaliza y envía la cotización 1”*.

---

## 8. Checklist post-deploy (Foundry + smoke)

Usar después de desplegar AgentesNode con los workflows:

- [ ] Function App en Azure tiene `AzureWebJobsStorage` configurado  
- [ ] `SISTEMA_API_URL` y `SISTEMA_API_TOKEN` correctos en App Settings  
- [ ] `POST /api/workflows/quotes/{id}/close` responde 200/202 (no 500 por storage)  
- [ ] Actualizar / reimportar OpenAPI (`instruction.json` v1.2) en la Action del agente Foundry  
- [ ] Verificar que aparecen tools `iniciar_cierre_cotizacion` y `obtener_estado_workflow`  
- [ ] Smoke chat: pedir cierre+envío de una cotización de prueba  
- [ ] Si el starter devolvió 202, confirmar que el agente (o una llamada manual) consulta el status  
- [ ] Labels visibles en el chat (`config/agent.php` desplegado en Railway/Sistema)

---

## 9. Cumplimiento del rubro (paso 8)

| Requisito | Estado |
|-----------|--------|
| Diagrama del workflow | Sí (§2) |
| Manejo de errores | Sí (§4) |
| Reintentos | Sí (PDF 3, email 2) |
| Integración desde el agente | Sí (OpenAPI + instrucciones) |
| Plataforma | Azure Durable Functions |

---

## 10. Relación con otros entregables

- Tooling serverless: Functions HTTP + proxy Laravel  
- Patrón agentic: ReAct decide *cuándo* lanzar; Durable ejecuta el *cómo* multi-paso  
- CI/CD: mismo pipeline de AgentesNode despliega estas functions  
