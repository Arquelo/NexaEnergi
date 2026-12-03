# CI/CD Completo — NexaEnergi

Documento del entregable **CI/CD** (Proyecto 3 — paso 9).

---

## 1. Objetivo

Automatizar, en push a `main`:

| Requisito del curso | Cómo se cubre |
|---------------------|---------------|
| Construir imágenes Docker | Workflows en **Sistema** y **AgentesNode** |
| Desplegar Functions | GitHub Actions → **Azure Function App** (repo AgentesNode) |
| Desplegar el orquestador | **Railway** (auto-deploy desde `main`); bloque de deploy en Actions documentado/comentado |
| Manejar variables y secrets | GitHub Secrets + App Settings Azure + Variables Railway |
| Correr tests automáticos | PHPUnit Feature `Agentes` + artifact con resultados |

---

## 2. Repositorios y disparadores

| Repo GitHub | Carpeta local | Workflow | Trigger |
|-------------|---------------|----------|---------|
| [NexaEnergi](https://github.com/Arquelo/NexaEnergi) | `Sistema/` | `.github/workflows/ci-cd.yml` | `push` / `PR` a `main` |
| [NexaEnergi-Azure-Functions](https://github.com/Arquelo/NexaEnergi-Azure-Functions) | `AgentesNode/` | `.github/workflows/deploy-azure.yml` | `push` a `main` + `workflow_dispatch` |

Complementarios en Sistema (ya existentes):

- `docker-scan.yml` — build + Trivy  
- `deploy.yml` — legado FTP (Akky); no forma parte del flujo Railway/Azure actual  

---

## 3. Pipeline AgentesNode → Azure Functions

Archivo: `AgentesNode/.github/workflows/deploy-azure.yml`

```
push main
   │
   ▼
[build] npm ci → validar host.json/src → docker build nexaenergi-tools
   │
   ▼
[deploy] azure/login → Azure/functions-action → (opcional) sync App Settings
```

### 3.1 Secrets requeridos (repo Functions)

| Secret | Uso |
|--------|-----|
| `AZURE_CREDENTIALS` | JSON del service principal para `azure/login` |
| `AZURE_FUNCTIONAPP_NAME` | Nombre de la Function App |

### 3.2 Secrets opcionales

| Secret | Uso |
|--------|-----|
| `AZURE_RESOURCE_GROUP` | Resource group para `az functionapp config appsettings set` |
| `SISTEMA_API_URL` | Origen Laravel (p. ej. URL Railway) |
| `SISTEMA_API_TOKEN` | Bearer Sanctum hacia `/api/v1/agent` |

Si faltan los opcionales, el deploy igual publica el código; solo se omite el sync de App Settings (puedes configurarlas en el Portal de Azure).

### 3.3 Crear `AZURE_CREDENTIALS`

```bash
az ad sp create-for-rbac \
  --name "github-nexaenergi-functions" \
  --role contributor \
  --scopes /subscriptions/<SUB_ID>/resourceGroups/<RG> \
  --sdk-auth
```

Pegar el JSON completo como secret `AZURE_CREDENTIALS`.

### 3.4 Variables en Azure (no en el código)

- `FUNCTIONS_WORKER_RUNTIME=node`  
- `SISTEMA_API_URL`  
- `SISTEMA_API_TOKEN`  
- Storage / Application Insights según el plan de la Function App  

Referencia local sin secretos: `local.settings.json.example`.

---

## 4. Pipeline Sistema → Tests + Docker (+ Railway)

Archivo: `Sistema/.github/workflows/ci-cd.yml`

```
push/PR main
   │
   ├─► [test] composer install → phpunit Agentes → artifact JUnit/testdox
   │
   ├─► [build-docker] docker build -f docker/php/Dockerfile (orchestrator)
   │
   └─► [deploy] paso informativo
              (Railway ya despliega desde main; código de deploy comentado)
```

### 4.1 Tests automáticos

Suite bajo `tests/Feature/Agentes/`:

| Clase | Qué valida |
|-------|------------|
| `AgentHealthTest` | `GET /api/v1/agent/health` → envelope `success` |
| `ClienteControllerTest` | listado (service mock) + validación 422 al crear vacío |
| `ProductoControllerTest` | listado (service mock) + validación 422 al crear vacío |

Ejecución local:

```bash
cd Sistema
php vendor/bin/phpunit --testsuite=Feature --filter=Agentes
```

En CI se generan y **suben como artifact** (retención 30 días):

- `storage/logs/ci/phpunit-agentes.xml` (JUnit)  
- `storage/logs/ci/phpunit-agentes.txt` (testdox)  

Nombre del artifact: `agent-test-results-<sha>`.

### 4.2 Imagen Docker del orquestador

```bash
docker build -f docker/php/Dockerfile --target runtime -t nexaenergi-orchestrator:latest .
```

El push a registry (GHCR/Docker Hub) está **comentado** en el workflow; descomentar si se necesita publicar la imagen además del deploy Railway.

### 4.3 Deploy del orquestador (Railway)

**Producción actual:** Railway está enlazado al repo `NexaEnergi` / rama `main` y construye/despliega solo.

Por fines prácticos del curso, el job `deploy` del workflow:

1. Deja constancia escrita de esa estrategia.  
2. Incluye **código de referencia comentado** (Railway CLI / API redeploy) por si se quiere un deploy explícito desde Actions.  

Variables y secrets del orquestador viven en **Railway → Variables** (`APP_KEY`, `DB_*`, `AZURE_*`, `MAIL_*`, etc.). No se versionan en `.env`.

---

## 5. Mapa de secrets y variables

```
GitHub (AgentesNode)          Azure Function App
  AZURE_CREDENTIALS    ──►    login + deploy
  AZURE_FUNCTIONAPP_*  ──►    destino
  SISTEMA_API_*        ──►    App Settings (proxy → Laravel)

GitHub (Sistema)              Uso
  (ninguno obligatorio)  ──►  tests + build Docker
  RAILWAY_* (opc.)       ──►  solo si se descomenta deploy

Railway (Sistema)             Producción orquestador
  APP_KEY, DB_*, AZURE_*, MAIL_* …
```

---

## 6. Cumplimiento del rubro (paso 9)

| Requisito | Estado |
|-----------|--------|
| Construir imágenes Docker | Sí — `nexaenergi-tools` y `nexaenergi-orchestrator` |
| Desplegar Functions/Lambda | Sí — Azure Functions desde AgentesNode |
| Desplegar orquestador | Sí vía Railway; Actions documenta/comenta el redeploy |
| Variables y secrets | Sí — GitHub Secrets + Azure App Settings + Railway Variables |
| Tests automáticos | Sí — Feature Agentes + artifact de resultados |

---

## 7. Cómo activarlo (checklist)

### AgentesNode

1. Subir `.github/workflows/deploy-azure.yml` a `main`.  
2. Crear secrets `AZURE_CREDENTIALS` y `AZURE_FUNCTIONAPP_NAME`.  
3. (Recomendado) `AZURE_RESOURCE_GROUP`, `SISTEMA_API_URL`, `SISTEMA_API_TOKEN`.  
4. Hacer push a `main` o correr **Actions → Deploy Azure Functions → Run workflow**.  

### Sistema

1. Subir `.github/workflows/ci-cd.yml` y `tests/Feature/Agentes/*`.  
2. Verificar en Actions el job **Tests agentes** y descargar el artifact.  
3. Confirmar que Railway sigue desplegando desde `main`.  
4. No hace falta secret de Railway salvo que se descomente el bloque de deploy.  

---

## 8. Relación con otros entregables

- Contenerización: `docs/Docker_NexaEnergi.md`  
- Tools serverless: Functions + OpenAPI (`AgentesNode/instruction.json`)  
- Workflows Durable: `docs/Workflows_NexaEnergi.md` (cierre cotización; requiere `AzureWebJobsStorage`)  
- Arquitectura: orquestador Laravel ↔ Azure Foundry ↔ Functions ↔ API agentes  
