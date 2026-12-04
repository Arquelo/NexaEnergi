# Riesgos y Mitigaciones — NexaEnergi

Documento del entregable **Riesgos y mitigaciones** (Proyecto 3 — documentación final).

---

## 1. Objetivo

Identificar riesgos técnicos, operativos y de costo del sistema agentic, con mitigaciones **aplicadas** o **recomendadas**.

Escala usada:

| Nivel | Significado |
|-------|-------------|
| Alto | Puede detener deploy, romper flujo crítico o disparar costo/latencia inaceptable |
| Medio | Degrada UX o confiabilidad; recuperable con intervención |
| Bajo | Impacto limitado o mitigado en el diseño actual |

---

## 2. Matriz de riesgos

| ID | Riesgo | Nivel | Mitigación | Estado |
|----|--------|-------|------------|--------|
| R01 | Vendor lock-in Azure / Foundry | Medio | Documentar contratos OpenAPI + API Laravel; tools como proxy | Aceptado / documentado |
| R02 | Rate limit LLM (HTTP 429) | Alto | Filtros servidor, `limit`, no listar catálogos enteros; contrato compacto | **Mitigado** |
| R03 | Tokens/contexto excesivos | Alto | Compactar `instruction.json`; pedir datos precisos | **Mitigado** (~95% en consultas clave) |
| R04 | Alucinación de IDs/datos | Alto | Reglas “no inventar IDs”; tools tipadas; envelopes `success=false` | **Mitigado** |
| R05 | `AzureWebJobsStorage` vacío → sync triggers falla | Alto | Enlazar Storage Account; documentar en CI/CD y Workflows | **Mitigado** |
| R06 | Disco efímero Railway (PDF desaparece) | Alto | `asegurarPdfEnDisco` regenera si falta archivo | **Mitigado** |
| R07 | Dependencia de `public/storage` symlink | Medio | Mail/adjuntos vía `Storage::disk('public')` | **Mitigado** |
| R08 | Carpeta `pdfs/` inexistente en contenedor | Medio | `mkdir` en generación + entrypoint | **Mitigado** |
| R09 | Cold start Functions / Durable | Medio | Timeouts agente 120s; starter workflow espera ~45s + status | Mitigado parcialmente |
| R10 | Reintentos de correo duplican envíos | Medio | Retry email limitado (2); documentado en Workflows | Mitigado parcialmente |
| R11 | Secrets en repos / logs | Alto | App Settings, GitHub Secrets, `sensitive_keys`, no commit `.env` | En curso / disciplina operativa |
| R12 | Deploy Railway sin `package-lock` (dockerignore) | Alto | Quitar lockfile de `.dockerignore` | **Mitigado** |
| R13 | Tools individuales vs workflow (doble camino) | Bajo | Instrucciones OpenAPI: preferir workflow para cierre | Documentado |
| R14 | Observabilidad fragmentada (3 portales) | Medio | Runbook en Observabilidad (orden Foundry → Log stream → agentes.log) | Documentado |
| R15 | Rutas `/temp/*` expuestas | Medio | Middleware `auth`; retirar en endurecimiento prod | Mitigado parcialmente |
| R16 | Costo GPT-4o vs mini en picos | Medio | Modelo `gpt-4.1-mini` + optimización tokens | **Mitigado** |
| R17 | Fallos Foundry con tokens 0 (pre-LLM) | Medio | Revisar endpoint/auth/cuotas; Seguimientos filtra Erróneo | Monitoreo |
| R18 | Ambigüedad `buscar_*` (varios matches) | Medio | HTTP 400 + `errors.matches`; agente debe refinar | **Mitigado** en API |
| R19 | Histórico de chat largo encarece contexto | Medio | Nuevas conversaciones; Memory acotada por hilo | Mitigado parcialmente |
| R20 | Disponibilidad regional Azure | Bajo | Un solo region (westus3) documentada; aceptar SPOF cloud | Aceptado |

---

## 3. Detalle de riesgos críticos

### R02 / R03 — Rate limit y tokens
**Síntoma:** consultas “últimos clientes” con >60k tokens; 429 al encadenar.  
**Causa:** listar catálogo completo y filtrar en el LLM.  
**Mitigación:** filtros/`limit`/`buscar_*` en Laravel + reglas en OpenAPI.  
**Evidencia:** `Estrategia_Optimizacion_NexaEnergi.md`.

### R05 — Deploy Functions
**Síntoma:** upload OK, `Syncing triggers` BadRequest.  
**Causa:** `AzureWebJobsStorage` vacío (Durable lo exige).  
**Mitigación:** connection string de `stnexaenergitools` en App Settings.

### R06 / R07 / R08 — PDF y correo
**Síntoma:** “PDF no existe” tras generar o tras redeploy.  
**Causa:** BD con `pdf_path` pero disco limpio; o ruta vía symlink inexistente.  
**Mitigación:** regenerar si falta archivo; Storage disk directo; crear directorios.

### R12 — CI/CD Railway
**Síntoma:** `npm ci` EUSAGE.  
**Causa:** `.dockerignore` excluía `package-lock.json` del contexto de build.  
**Mitigación:** no ignorar lockfile ni configs Vite necesarios.

---

## 4. Riesgos residuales y seguimiento

| Riesgo residual | Acción futura sugerida |
|-----------------|------------------------|
| Almacenamiento efímero | Volumen persistente / blob storage para PDFs |
| Reenvío de correo en retry | Idempotencia con flag `correo_enviado_at` |
| `/temp/*` | Eliminar o proteger con token de ops |
| SPOF Azure | Plan B documental (mismo OpenAPI hacia otro host) |
| Evaluación de calidad de respuestas | LLM-as-a-Judge (no implementado; opcional punto 3) |

---

## 5. Controles de seguridad y gobernanza

| Control | Implementación |
|---------|----------------|
| Auth chat / temp logs | Sesión web (`auth`) |
| Auth API agente | Bearer Sanctum desde Functions |
| Secrets Functions | App Settings + GitHub Secrets (`AZURE_CREDENTIALS`, etc.) |
| Redacción en telemetría de tools | `config/agent.php` → `sensitive_keys` |
| Confirmación destructiva | Summaries OpenAPI (eliminar pide confirmación) |
| Límites de alcance | Caso de uso: no RAG, solo CRUDs expuestos + correo/PDF |

---

## 6. Relación con observabilidad

Ante un incidente:

1. **Seguimientos Foundry** — ¿falló el agente o el turno?  
2. **Secuencia de registro Functions** — ¿falló la tool/Durable?  
3. **Log `agentes`** — ¿falló el backend de negocio?

Ver `docs/Observabilidad_NexaEnergi.md`.

---

## 7. Conclusión

Los riesgos de mayor impacto observados en el desarrollo (tokens/429, storage Durable, PDF en Railway, lockfile CI) tienen **mitigación aplicada y evidencia**. Permanecen riesgos residuales de plataforma cloud y de madurez operativa (persistencia de archivos, idempotencia de correo, limpieza de rutas temp), documentados para trabajo futuro.
