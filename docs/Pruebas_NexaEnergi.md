# Pruebas — NexaEnergi

Documento del entregable **Pruebas** (Proyecto 3 — documentación final).  
Describe el plan de pruebas aplicado al agente, tools serverless, workflows, CI/CD y backend.

---

## 1. Objetivo

Verificar que el sistema agentic cumple:

- Contratos del API de agentes (`success` / `message` / `data|errors`)
- Integración Azure Foundry ↔ Functions ↔ Laravel
- Workflow Durable de cierre de cotización
- Pipelines de despliegue
- Regresión básica de pantallas de observabilidad del agente

---

## 2. Alcance

| Incluido | Excluido (o solo smoke manual) |
|----------|--------------------------------|
| Feature/Unit PHPUnit del API agentes | Pruebas E2E UI exhaustivas del cotizador clásico |
| Smoke de health y envelopes de error | Load testing formal (k6/JMeter) |
| Validación de deploy CI/CD | Pentest / seguridad ofensiva |
| Smoke de workflow y correo | Cobertura 100% de todos los operationId |
| Revisión de Seguimientos Foundry | Pruebas multi-región Azure |

---

## 3. Niveles de prueba

```text
Unit / Feature (PHPUnit)
        │
        ▼
Integración (Functions + API + Storage)
        │
        ▼
Sistema / smoke (chat agente, workflow, correo)
        │
        ▼
Observabilidad (Seguimientos + Log stream + agentes.log)
```

---

## 4. Pruebas automatizadas (Laravel)

### 4.1 Suite Feature — Agentes

Ubicación: `tests/Feature/Agentes/`

| Clase | Qué valida |
|-------|------------|
| `AgentHealthTest` | `GET /api/v1/agent/health` → envelope `success` |
| `ClienteControllerTest` | Listado (service mock) + validación 422 al crear vacío |
| `ProductoControllerTest` | Listado (service mock) + validación 422 al crear vacío |
| `AgentErrorEnvelopeTest` | 404 de agente explica registro inexistente (no genérico Laravel) |

Ejecución local / CI:

```bash
cd Sistema
php vendor/bin/phpunit --testsuite=Feature --filter=Agentes
```

En CI (`ci-cd.yml`) se genera artifact JUnit/testdox bajo `storage/logs/ci/`.

### 4.2 Suite Unit — Pantallas Azure

Ubicación: `tests/Unit/Azure/AgentPantallasTest.php`

| Caso | Qué valida |
|------|------------|
| Estimación de costo | Tarifa GPT-4.1-mini sobre tokens de referencia |
| Catálogo de acciones | Sale del contrato OpenAPI; marca límites (ej. Servicios solo consulta) |

### 4.3 Criterio de aceptación automatizado

- Todos los tests de Agentes + `AgentPantallasTest` en verde
- Artifact de CI disponible en push/PR a `main`

---

## 5. Pruebas de integración (Azure Functions)

| ID | Caso | Pasos | Resultado esperado |
|----|------|-------|--------------------|
| IF-01 | Health Functions | `GET /api/HttpExample` o ruta de prueba | HTTP 200 |
| IF-02 | Proxy clientes | `GET /api/clients?limit=5` con token | Envelope Laravel vía Function |
| IF-03 | Deploy CI | Push a `main` repo Functions | Workflow verde + sync triggers OK |
| IF-04 | Storage Durable | App Setting `AzureWebJobsStorage` | Hub Durable operativo (log stream sin BadRequest de sync) |
| IF-05 | Workflow cierre | `POST /api/workflows/quotes/{id}/close` | 200 Completado o 202 + status consultable |

---

## 6. Pruebas de sistema / smoke (agente)

| ID | Caso | Cómo | Esperado |
|----|------|------|----------|
| SM-01 | Saludo | Chat web Asistencia IA | Respuesta sin tool o tool mínima; tokens base acotados |
| SM-02 | Consulta acotada | “Últimos N clientes/cotizaciones” | Usa filtros/`limit`; no lista catálogo completo |
| SM-03 | Alta cliente | Pedir crear cliente con datos | Tool `crear_cliente`; envelope success o validación clara |
| SM-04 | Cotización multi-paso | Crear / panel / inversor | Encadena tools; IDs reales |
| SM-05 | Cierre + envío | Preferir workflow Durable | `iniciar_cierre_cotizacion` (± status) |
| SM-06 | Correo | `/temp/enviar-correo-cotizacion` o tool email | PDF asegurado en disco + correo enviado |
| SM-07 | Error controlado | ID inexistente | Mensaje de negocio (`success=false`), sin crash |

---

## 7. Pruebas de observabilidad

| ID | Caso | Herramienta |
|----|------|-------------|
| OB-01 | Traza Completado/Erróneo | Foundry → Seguimientos |
| OB-02 | Invocación Function / Durable | Function App → Secuencia de registro |
| OB-03 | I/O backend | `/temp/agentes-log` o `storage/logs/agentes-*.log` |

Detalle: `docs/Observabilidad_NexaEnergi.md`.

---

## 8. Ambiente de pruebas

| Componente | Ambiente |
|------------|----------|
| Orquestador Laravel | Local Laragon / Docker Compose / Railway |
| Tools | Azure Function App `func-nexaenergi-tools` |
| Agente | Azure AI Foundry proyecto `Agentes_Serverless_Tools-proj` |
| Modelo | `gpt-4.1-mini` |
| BD | MySQL (dev/prod según despliegue) |

---

## 9. Evidencia a conservar

- Salida PHPUnit / artifact CI  
- Capturas de Seguimientos (duración, tokens, estado)  
- Fragmentos de Log stream y `agentes.log`  
- Resultados de smoke SM-01…SM-07  

Los **resultados cuantitativos** se consolidan en `docs/Resultados_NexaEnergi.md`.
