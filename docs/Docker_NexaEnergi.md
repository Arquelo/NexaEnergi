# Contenerización con Docker — NexaEnergi

Documento del entregable **Contenerización con Docker** (Proyecto 3 — paso 4).

---

## 1. Objetivo

Contenerizar los **servicios propios** de NexaEnergi para que el orchestrator, las APIs internas (tools + mocks) y los servicios auxiliares se construyan, ejecuten y escaneen de forma reproducible, con buenas prácticas de seguridad y eficiencia de imagen.

---

## 2. Servicios propios contenerizados

| Categoría del proyecto | Servicio Compose | Tecnología | Imagen | Puerto host |
|------------------------|------------------|------------|--------|-------------|
| **Orchestrator backend** | `orchestrator` | Laravel PHP-FPM 8.2 | `nexaenergi-orchestrator:local` | (interno 9000) |
| **Orchestrator backend** | `web` | Nginx Alpine | `nexaenergi-web:local` | `8091` |
| **APIs internas** | `tools` | Azure Functions (Node 20) | `nexaenergi-tools:local` | `7071` |
| **APIs internas simuladas** | `api-mocks` | Node HTTP mock | `nexaenergi-api-mocks:local` | `3200` |
| **Servicios auxiliares** | `logging` | Recolector de logs mock | `nexaenergi-logging:local` | `3100` |
| **Servicios auxiliares** | `db` | MySQL 8.0 | `mysql:8.0` | `3307` |

Orquestación: `Sistema/docker-compose.yml` (proyecto Compose `nexaenergi`).

### 2.1 Orchestrator backend

- **`orchestrator`**: backend Laravel (agente + API de negocio `api/v1/agent` + UI).
- **`web`**: reverse proxy Nginx que sirve `public/` y reenvía PHP a `orchestrator:9000`.

Dockerfile: `Sistema/docker/php/Dockerfile`  
Nginx: `Sistema/docker/nginx/Dockerfile`

### 2.2 APIs internas (tools) y simuladas

- **`tools`**: funciones serverless de `AgentesNode` (clientes, productos, tarifas, servicios, cotizaciones) ejecutadas con Azure Functions Core Tools dentro del contenedor.
- **`api-mocks`**: API REST simulada con respuestas fijas (`/api/v1/agent/clientes`, productos, cotizaciones) para demos, pruebas locales y fallback sin depender de BD.

Dockerfile tools: `AgentesNode/Dockerfile`  
Dockerfile mocks: `Sistema/docker/mocks/Dockerfile`

### 2.3 Servicios auxiliares

- **`logging`**: endpoint `POST/GET /logs` + `/health` para capturar eventos de observabilidad en local.
- **`db`**: MySQL 8 como persistencia del orchestrator (credenciales solo por secrets externos).

Dockerfile logging: `Sistema/docker/logging/Dockerfile`

---

## 3. Diagrama de contenedores

```
                    ┌─────────────────────────────────────────────┐
  Vendedor / HTTP   │                  Docker network             │
        │           │              nexaenergi_net                 │
        ▼           │                                             │
   :8091 web ───────┼──► orchestrator (php-fpm) ──► db (mysql)    │
   (nginx)          │                                             │
                    │   tools (:7071) ──HTTP──► web / orchestrator│
                    │   api-mocks (:3200)                         │
                    │   logging (:3100)                           │
                    └─────────────────────────────────────────────┘
```

Flujo agentic (resumen): **Chat → Orchestrator → Azure Foundry → tools (Functions) → API Laravel → Observe**.

---

## 4. Requisitos cumplidos

### 4.1 Multi-stage

Todas las imágenes propias usan build en etapas (`AS vendor|deps|build` → `AS runtime`):

| Imagen | Stage 1 | Stage 2 (runtime) |
|--------|---------|-------------------|
| Orchestrator | `composer:2` — `composer install` + dump-autoload | `php:8.2-fpm-alpine` — solo runtime + código |
| Tools | `node:20-bookworm-slim` — `npm ci` | Misma base slim + Azure Functions Core Tools |
| Web | (capa de config) | `nginx:1.27-alpine` + `public/` |
| api-mocks / logging | Copia de artefactos | `node:20-alpine` mínimo |

Beneficio: herramientas de compilación y dependencias de build **no** quedan en la imagen final.

### 4.2 Non-root

| Contenedor | Usuario de ejecución |
|------------|----------------------|
| `orchestrator` | `appuser` (UID 10001) |
| `web` | `nginx` |
| `tools` | `node` |
| `api-mocks` | `node` |
| `logging` | `node` |

Adicional en Compose: `security_opt: no-new-privileges:true` en los servicios propios.  
Nginx escucha en **8080** (puerto no privilegiado). PHP-FPM pool alineado al usuario non-root (`docker/php/zz-docker.conf`).

### 4.3 Imágenes livianas

Bases elegidas por tamaño y propósito:

| Base | Uso |
|------|-----|
| `php:8.2-fpm-alpine` | Orchestrator |
| `nginx:1.27-alpine` | Front HTTP |
| `node:20-alpine` | mocks y logging |
| `node:20-bookworm-slim` | tools (requiere glibc + ICU para Functions Core Tools) |

Tamaños observados en build local (referencia):

| Imagen | Tamaño aprox. |
|--------|----------------|
| `nexaenergi-web` | ~91 MB |
| `nexaenergi-api-mocks` | ~193 MB |
| `nexaenergi-logging` | ~193 MB |
| `nexaenergi-orchestrator` | ~396 MB |
| `nexaenergi-tools` | mayor (incluye Azure Functions Core Tools) |

`.dockerignore` evita copiar `vendor`, `node_modules`, `.env*`, docs innecesarios y artefactos de build al contexto.

### 4.4 Secrets externos

Los secretos **no se bakean** en las imágenes.

| Mecanismo | Detalle |
|-----------|---------|
| Archivo | `.env.docker` (gitignored) |
| Plantilla | `.env.docker.example` (sin valores reales) |
| Compose | `env_file: .env.docker` + variables `${MYSQL_*}` |
| Tools | `SISTEMA_API_URL` / `SISTEMA_API_TOKEN` por entorno; `local.settings.json` de secrets **no** se copia a la imagen |

Variables sensibles típicas: `APP_KEY`, `MYSQL_ROOT_PASSWORD`, `MYSQL_PASSWORD`, `AZURE_CLIENT_SECRET`, `SISTEMA_API_TOKEN`.

### 4.5 Vulnerability scanning

| Pieza | Ubicación |
|-------|-----------|
| Script Windows | `Sistema/docker/scripts/scan.ps1` |
| Script bash | `Sistema/docker/scripts/scan.sh` |
| CI | `.github/workflows/docker-scan.yml` (Trivy) |
| Reportes | `Sistema/storage/docker-scan/` |

Herramienta: **Trivy** (Aqua Security). Escanea las imágenes `nexaenergi-*:local` con severidades `CRITICAL,HIGH,MEDIUM` y puede fallar el pipeline en hallazgos ≥ umbral (`CRITICAL` por defecto).

```powershell
# Instalación (Windows)
winget install AquaSecurity.Trivy

cd Sistema
docker compose --env-file .env.docker build
.\docker\scripts\scan.ps1
```

---

## 5. Artefactos del repositorio

```
Sistema/
  docker-compose.yml
  .env.docker.example
  .dockerignore
  docker/
    php/Dockerfile          # Orchestrator multi-stage
    php/entrypoint.sh
    php/zz-docker.conf
    nginx/Dockerfile
    nginx/default.conf
    nginx/nginx.conf
    mocks/Dockerfile        # APIs internas simuladas
    mocks/server.js
    logging/Dockerfile      # Auxiliar logging
    logging/server.js
    scripts/scan.ps1
    scripts/scan.sh
  .github/workflows/docker-scan.yml
  docs/Docker_NexaEnergi.md

AgentesNode/
  Dockerfile                # Tools / Functions
  .dockerignore
  local.settings.json.example
```

---

## 6. Cómo construir y ejecutar

```powershell
cd Sistema
copy .env.docker.example .env.docker
# Completar APP_KEY, MYSQL_*, AZURE_*, SISTEMA_API_TOKEN

# Recomendado en equipos con poca RAM: build por servicio
docker compose --env-file .env.docker build api-mocks logging web
docker compose --env-file .env.docker build orchestrator
docker compose --env-file .env.docker build tools

docker compose --env-file .env.docker up -d
```

### Healthchecks / smoke

| URL | Esperado |
|-----|----------|
| `http://localhost:3200/health` | `api-mocks` ok |
| `http://localhost:3100/health` | `logging` ok |
| `http://localhost:7071/api/HttpExample` | Functions responde |
| `http://localhost:8091/health` | Nginx ok |

---

## 7. Decisiones de diseño

| Decisión | Motivo |
|----------|--------|
| Separar `orchestrator` y `web` | PHP-FPM + Nginx es el patrón estándar; permite non-root y bases Alpine distintas |
| Contenerizar `AgentesNode` además de mocks | Cumple “APIs internas” reales (tools) y “simuladas” (mocks) |
| Secrets solo por `.env.docker` | Cumple el requisito; evita filtrar tokens en capas de imagen |
| Trivy + script + CI | Escaneo reproducible en local y en GitHub Actions |
| Build secuencial en Windows | Evita saturar Docker Desktop al compilar PHP + instalar Functions en paralelo |

---

## 8. Conclusión

NexaEnergi cumple el entregable de **Contenerización con Docker**: servicios propios del orchestrator, APIs internas (tools + simuladas) y auxiliares (logging, MySQL) corren en contenedores con **multi-stage**, **non-root**, **imágenes livianas**, **secrets externos** y **vulnerability scanning**.

Documentos relacionados: `Arquitectura_NexaEnergi.md`, `Tools_NexaEnergi.md`, `Proyecto3_Agentes_Serverless_Tools.md`.
