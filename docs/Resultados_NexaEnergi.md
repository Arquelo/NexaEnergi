# Resultados — NexaEnergi

Documento del entregable **Resultados** (Proyecto 3 — documentación final).  
Consolida evidencias de pruebas, optimización y operación del agente.

---

## 1. Resumen ejecutivo

El agente administrativo NexaEnergi opera en producción académica con:

- Chat web + historial  
- Tools serverless (Azure Functions) sobre API Laravel  
- Workflow Durable de cierre (finalizar → PDF → correo)  
- CI/CD (GitHub Actions → Azure Functions; Railway → orquestador)  
- Observabilidad en tres capas (Foundry Seguimientos, Log stream Functions, logs backend)

Las optimizaciones de contrato OpenAPI y filtrado en servidor redujeron drásticamente tokens y riesgo de *rate limit*, habilitando más tools con menor costo por turno.

---

## 2. Resultados de pruebas automatizadas

| Suite | Resultado | Evidencia |
|-------|-----------|-----------|
| Feature Agentes (health, clientes, productos, envelopes 404) | **OK** (casos verdes en corridas locales/CI) | `phpunit --filter=Agentes` + artifact CI |
| Unit pantallas agente (costo GPT-4.1-mini, catálogo acciones) | **OK** | `AgentPantallasTest` |
| CI Orchestrator (`ci-cd.yml`) | Build Docker + tests + job deploy documentado | Actions en repo NexaEnergi |
| CI Functions (`deploy-azure.yml`) | Deploy a Function App tras corregir `AzureWebJobsStorage` | Actions + publish CLI |

---

## 3. Resultados de optimización (tokens / latencia / costo)

Fuente detallada: `docs/Estrategia_Optimizacion_NexaEnergi.md`.

### 3.1 Antes vs después (consultas equivalentes)

| Escenario | Antes (tokens entrada) | Después (tokens entrada) | Reducción |
|-----------|------------------------|--------------------------|-----------|
| Saludo / contexto base | ~4,000 | ~1,300–2,500 | ~40–65% |
| “Último cliente” / listado acotado | ~63,000–66,000 | ~2,800 | **~95%** |
| Cotizaciones / flujos 2 pasos | Picos / 429 | ~1,500–4,100 | Estable |

### 3.2 Costo estimado por turno (GPT-4.1-mini)

| Escenario | Costo aprox. USD |
|-----------|------------------|
| Pico previo “últimos clientes” | ≈ $0.0266 |
| “Último cliente” optimizado | ≈ $0.0013 |
| Saludo optimizado | ≈ $0.0006 |

Interpretación: **~20×** menos costo en el escenario de consulta pesada, además de menos latencia y sin el patrón de 429 observado antes.

### 3.3 Capacidad

Se expuso **casi el doble de tools** respecto a la fase temprana, con **menos** tokens de contexto base gracias a la compactación de `instruction.json`.

---

## 4. Resultados de operación del agente (Foundry Seguimientos)

Muestra operativa (ventana “Último día”, agente `nexaenergi-agent-…`):

| Indicador | Observación |
|-----------|-------------|
| Estados | Mezcla de **Completado** y **Erróneo** |
| Duración (Completado) | Orden ~0.7–6 s en la muestra |
| Tokens (Completado) | Entrada ~2.5k–3.9k; salida ~25–160 |
| Erróneo | Tokens 0/0 → fallo temprano (infra/config), no consumo de modelo |
| Coste estimado (Completado) | &lt; 0,01 USD por traza en la muestra |

Conclusión: el canal de Seguimientos permite medir rendimiento y discriminar fallos de agente vs fallos previos al LLM.

---

## 5. Resultados de Functions / workflows

| Área | Resultado |
|------|-----------|
| Deploy Functions | OK tras asignar `AzureWebJobsStorage` a `stnexaenergitools` |
| Log stream | Actividad Durable (lease/colas Storage) con respuestas 200 |
| Workflow cierre | Implementado (`iniciar_cierre_cotizacion` / status); tools individuales conservadas |
| Proxy API | Functions reenvían a Railway `/api/v1/agent` con Sanctum |

---

## 6. Resultados de backend (PDF / correo / logs)

| Caso | Resultado | Nota |
|------|-----------|------|
| Generar PDF sin carpeta `pdfs` | Fallaba | Mitigado con `mkdir` automático |
| Correo con `pdf_path` en BD pero archivo borrado (disco efímero) | Fallaba | Mitigado con `asegurarPdfEnDisco` |
| Ruta `public/storage` sin symlink | Fallaba el adjunto | Mitigado con `Storage::disk('public')` |
| Envelope y logs `agentes` | Operativos | Éxito/error con request/response |

Prueba manual web: `/temp/enviar-correo-cotizacion` (auth) para validar el pipeline PDF→correo.

---

## 7. Cumplimiento frente a KPIs del caso de uso

| KPI | Resultado cualitativo |
|---------------|----------------------|
| Task Success Rate | Flujos smoke principales completables; fallos tempranos visibles en Seguimientos |
| Tool-Call Success Rate | Alto en infra tras storage; negocio validado vía logs/envelopes |
| Latencia | Turnos simples &lt; ~8 s en muestras Foundry; multi-tool/workflow mayores |
| Pasos promedio | Reducidos al evitar listados masivos (filtros servidor) |
| Errores manejados | API agentes responde envelope; no crash del orquestador en casos controlados |

---

## 8. Entregables técnicos asociados

| Entregable | Documento / artefacto |
|------------|----------------------|
| Caso de uso | `Casos_de_Uso_NexaEnergi.md` |
| Modelo | `Modelo_NexaEnergi.md` |
| Patrón agentic | `Patron_Agentic_NexaEnergi.md` |
| Docker | `Docker_NexaEnergi.md` |
| Tools | `Tools_NexaEnergi.md` |
| Workflows | `Workflows_NexaEnergi.md` |
| CI/CD | `CICD_NexaEnergi.md` |
| Optimización | `Estrategia_Optimizacion_NexaEnergi.md` |
| Observabilidad | `Observabilidad_NexaEnergi.md` |
| Pruebas | `Pruebas_NexaEnergi.md` |
| Riesgos | `Riesgos_Mitigaciones_NexaEnergi.md` |

---

## 9. Conclusión de resultados

El proyecto demuestra un agente con tool-calling real, workflows serverless, CI/CD y observabilidad multi-capa. El hallazgo más fuerte cuantitativo es la **reducción ~95% de tokens** en consultas equivalentes tras filtros servidor + contrato compacto, con impacto directo en costo, latencia y estabilidad (menos 429).
