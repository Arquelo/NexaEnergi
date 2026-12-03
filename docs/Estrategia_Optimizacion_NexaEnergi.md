# Estrategia de Optimización de Costos y Performance — NexaEnergi

Documento del entregable **Optimización de Costos y Performance**.  
Describe las mejoras **ya aplicadas**, la evidencia **antes / después** y las propuestas **pendientes de implementar** (incluido *small-first*).

---

## 1. Objetivo

Reducir:

- Tokens de entrada/salida por turno del agente  
- Pasos innecesarios del ciclo ReAct (tool-calling)  
- Latencia percibida y riesgo de *rate limit*  
- Costo operativo (LLM + invocaciones serverless)

sin perder capacidad funcional del agente (clientes, productos, tarifas, cotizaciones).

---

## 2. Estrategias implementadas

### 2.1 Reducción y compactación del contrato de tools (`instruction.json`)

**Problema:** el archivo de instrucciones / OpenAPI inyectado al agente era verboso. Un saludo inicial llegaba a ~4,000 tokens de entrada con **menos tools** que las actuales.

**Acción:** compactar descripciones, reglas y schemas en `AgentesNode/instruction.json` (reglas cortas, envelopes unificados, menos texto redundante).

**Resultado observado:**

| Indicador | Antes | Después |
|-----------|-------|---------|
| Peso aproximado del contexto de instrucciones / saludo inicial | ~4,000 tokens de entrada | ~1,300–2,500 tokens de entrada |
| Cantidad de tools expuestas | Menor | Casi el doble |
| Consultas con tool (picos de entrada) | ~60,000–72,000 tokens | ~1,400–4,100 tokens |

Se logró **más capacidad de tools con menos tokens de contexto**.

### 2.2 Flexibilidad en el backend (evitar sobreprocesamiento en el modelo)

**Problema:** el agente listaba catálogos amplios y filtraba en el LLM. Eso inflaba tokens de entrada, aumentaba steps ReAct y derivó en fallos por *rate limit* (HTTP 429).

**Acción:** API de agente con filtros en servidor, paginación y resolución flexible:

- `limit` (máx. 100), `sort_by`, `sort_dir`  
- Filtros por dominio (nombre, correo, tarifa, status, etc.)  
- Criterios `buscar_*` para create/update/delete sin obligar al modelo a “adivinar” IDs tras listados masivos  
- Reglas en el contrato: *no listar todo el catálogo para filtrar en el LLM*

**Resultado:** el filtrado y la resolución de entidades ocurren en Laravel / tools; el modelo solo decide *qué* pedir y *cómo* interpretar la respuesta.

---

## 3. Evidencia experimental — Antes de la optimización

Mediciones tomadas de ejecuciones reales del agente (tokens de entrada / salida / totales y latencia en ms).

| # | Interacción (resumen) | Entrada | Salida | Total | Latencia (ms) | Estado |
|---|------------------------|---------|--------|-------|---------------|--------|
| 1 | Saludo inicial | 3,976 | 19 | 3,995 | 2,373 | completado |
| 2 | Nombre del usuario | 4,058 | 50 | 4,108 | 5,397 | completado |
| 3 | Primeros 2 clientes | **65,926** | 171 | **66,097** | 7,034 | completado |
| 4 | Última cotización | 4,049 | 46 | 4,095 | 3,485 | completado |
| 5 | Último cliente | **65,808** | 85 | **65,893** | 13,125 | completado |
| 6 | ¿Puedes ejecutar 3 consultas? | **71,865** | 26 | **71,891** | 4,557 | completado |
| 7 | Últimos 3 clientes + tarifa + cotizaciones | — | — | — | — | **fallido (429 rate limit)** |
| 8 | Saludo | 3,976 | 19 | 3,995 | 2,483 | completado |
| 9 | ¿Puedes crear un cliente? | 1,333 | 95 | 1,428 | 2,999 | completado |
| 10 | Alta de cliente | 1,696 | 111 | 1,807 | 4,589 | completado |
| 11 | Qué se necesita para actualizar | 1,795 | 118 | 1,913 | 3,396 | completado |
| 12 | ¿Puedes generar cotización? | 1,930 | 130 | 2,060 | 3,684 | completado |
| 13 | Saludo | 1,327 | 24 | 1,351 | 2,893 | completado |
| 14 | Último cliente registrado | **63,488** | 122 | **63,610** | 8,005 | completado |

**Hallazgos previos:**

- Mensajes simples sin tools pesaban ~1.3k–4k tokens.  
- Consultas de listado/“último registro” disparaban **>60k tokens** de entrada.  
- Encadenar varias consultas en un mismo flujo provocó **rate limit** del deployment.

---

## 4. Evidencia experimental — Después de la optimización

| # | Interacción (resumen) | Entrada | Salida | Total | Latencia (ms) | Estado |
|---|------------------------|---------|--------|-------|---------------|--------|
| 1 | Saludo personalizado a Luis | 1,389 | 49 | 1,438 | 3,703 | completado |
| 2 | Saludo | 1,327 | 30 | 1,357 | 2,995 | completado |
| 3 | Listar cotizaciones | 1,446 | 83 | 1,529 | 5,477 | completado |
| 4 | Saludo NexaBot | 2,408 | 27 | 2,435 | 3,258 | completado |
| 5 | Saludo personalizado a Luis | 2,506 | 51 | 2,557 | 6,491 | completado |
| 6 | Último cliente registrado | **2,761** | 95 | **2,856** | 3,959 | completado |
| 7 | Buscar “Prueba Evotek” + cotizaciones | 3,757 | 181 | 3,938 | 4,601 | completado |
| 8 | Cotizaciones del cliente ID 445 | 4,076 | 62 | 4,138 | 4,080 | completado |

**Hallazgos posteriores:**

- El contexto base se mantiene en el orden de **~1.3k–2.5k** tokens.  
- Consultas equivalentes a “último cliente” bajaron de **~65k** a **~2.8k** tokens de entrada.  
- Flujos de 2 pasos (buscar cliente → cotizaciones) se mantienen bajo **~4k** tokens totales por turno.  
- No se observó el patrón de picos de 60k+ ni el 429 en esta muestra.

---

## 5. Comparación antes / después (consultas equivalentes)

| Escenario | Antes (entrada) | Después (entrada) | Reducción aprox. |
|-----------|-----------------|-------------------|------------------|
| Saludo / contexto base | ~4,000 | ~1,300–2,500 | ~40–65% |
| Último cliente / listado acotado | ~63,000–66,000 | ~2,800 | **~95%** |
| Consulta de cotizaciones | (incluida en flujos pesados / 429) | ~1,500–4,100 | Estable y viable |
| Tools disponibles | Menos | Casi el doble | Más capacidad, menos tokens |

Interpretación: la optimización no solo “acortó texto”; cambió el patrón de tool-calling de **traer mucho y razonar** a **pedir poco y preciso**.

---

## 6. Costo por 1,000 tokens (LLM)

Precios de referencia en **USD**, modalidad **Global Standard** de Azure OpenAI:

| Modelo | Entrada (1K tokens) | Salida (1K tokens) |
|--------|---------------------|--------------------|
| GPT-4o | $0.00250 | $0.01000 |
| GPT-4o-mini | $0.00015 | $0.00060 |
| **GPT-4.1-mini (seleccionado actualmente)** | **$0.00040** | **$0.00160** |

### 6.1 Estimación de costo por turno (modelo actual: GPT-4.1-mini)

Fórmula:

`costo ≈ (entrada/1000 × 0.00040) + (salida/1000 × 0.00160)`

| Escenario | Entrada | Salida | Costo estimado (USD) |
|-----------|---------|--------|----------------------|
| Antes — “últimos clientes” (pico) | 65,926 | 171 | ≈ **$0.0266** |
| Después — “último cliente” | 2,761 | 95 | ≈ **$0.0013** |
| Antes — saludo (~4k) | 3,976 | 19 | ≈ **$0.0016** |
| Después — saludo (~1.3k) | 1,327 | 30 | ≈ **$0.0006** |

En el escenario de consulta de clientes, el costo por turno baja aproximadamente **~20×** (de ~$0.027 a ~$0.001), además de reducir latencia y riesgo de 429.

### 6.2 Comparación si se usara GPT-4o en el mismo pico previo

| Modelo | Entrada 65,926 + salida 171 | Costo estimado |
|--------|-----------------------------|----------------|
| GPT-4.1-mini | 65.926×$0.00040 + 0.171×$0.00160 | ≈ $0.0266 |
| GPT-4o | 65.926×$0.00250 + 0.171×$0.01000 | ≈ **$0.1665** |
| GPT-4o-mini | 65.926×$0.00015 + 0.171×$0.00060 | ≈ $0.0100 |

Conclusión: **optimizar tokens multiplica el ahorro** independientemente del modelo; elegir un modelo “mini” lo refuerza.

---

## 7. Costo por invocación serverless (Azure Functions)

Las tools viven en Azure Functions (`AgentesNode`) como proxy al API del Sistema.

| Concepto | Enfoque de costeo |
|----------|-------------------|
| Unidad | 1 invocación HTTP de tool (p. ej. `listar_clientes`, `crear_cotizacion`) |
| Drivers de costo | Número de invocaciones × tiempo de ejecución × memoria (Consumption / plan usado) |
| Efecto de la optimización | Menos listados masivos y menos reintentos → **menos invocaciones por tarea** y payloads más pequeños |

**Ejemplo cualitativo de steps ReAct:**

| Enfoque | Steps tipicos para “último cliente” |
|---------|--------------------------------------|
| Antes (listar amplio + filtrar en LLM) | 1 tool call pesada (+ posible reintento) + mucho reasoning |
| Después (`limit` + `sort` en servidor) | 1 tool call ligera + respuesta corta |

Aunque el precio unitario de Functions sea bajo, reducir invocaciones y duración mejora el costo total y la cuota del modelo.

> Nota: el costo exacto en USD depende del plan de Azure Functions del resource group; este documento prioriza el impacto relativo (menos calls / menos duración) medido vía tokens y éxito de tareas.

---

## 8. Optimización de steps ReAct

Patrón del agente: **Reason → Act (tool) → Observe → Answer**.

| Estrategia | Cómo reduce profundidad |
|------------|-------------------------|
| Contrato compacto | Menos tokens fijos en cada reason |
| Filtros / `limit` / `sort` | 1 Act preciso en lugar de listar + re-razonar |
| `buscar_*` | Evita un Act extra solo para descubrir IDs |
| Reglas anti-reintento (404 / 500 / ambigüedad) | Evita bucles Act → Observe → Act inútiles |
| Confirmación en delete | Un step de clarificación controlado, no exploración ciega |

La evidencia del 429 en el escenario de “3 consultas” muestra el costo de **profundidad excesiva** antes de optimizar.

---

## 9. Propuesta: modelos *small-first* (no implementada)

Estado: **solo propuesta de diseño**. No está involucrada en el runtime actual (hoy se usa un deployment único: GPT-4.1-mini).

### 9.1 Idea

Enrutar cada turno según complejidad:

```
Usuario → Clasificador ligero / reglas
              │
              ├─ Tarea simple  → modelo pequeño (p. ej. GPT-4o-mini / 4.1-mini)
              │                  saludo, 1 consulta filtrada, FAQ
              │
              └─ Tarea compleja → modelo mayor (p. ej. GPT-4o / 4.1)
                                 cotización multi-step, ambigüedad, corrección de errores
```

### 9.2 Criterios sugeridos de enrutamiento

| Señal | Modelo preferido |
|-------|------------------|
| Saludo, 1 tool de lectura con filtros claros | Small |
| Create/update con todos los campos ya reunidos | Small |
| Cotización multi-step (cliente + tarifa + panel + inversor + PDF/correo) | Large (o small con handoff si falla) |
| Respuesta 400 ambigua / varios matches | Large para desambiguar con el usuario |
| Fallo reiterado del modelo small | Escalamiento a large (*fallback*) |

### 9.3 Beneficio esperado

- La mayoría del tráfico (consultas y saludos) se queda en el modelo barato.  
- El modelo caro se reserva para profundidad ReAct real.  
- Combinado con las optimizaciones ya hechas, el costo marginal por tarea compleja sigue acotado porque cada tool call ya es liviana.

### 9.4 Fuera de alcance actual

- No hay router multi-modelo en producción.  
- No hay métricas A/B small vs large en este documento (solo estimación de precios en §6).  
- La adopción quedaría como mejora futura de FinOps.

---

## 10. Otras propuestas (no implementadas / parciales)

### 10.1 Cache

| Candidato a cache | Motivo |
|-------------------|--------|
| Listado de tarifas / servicios (poco volátiles) | Evitar tool calls repetidas en la misma conversación |
| Resultado de `obtener_*` por ID durante el turno | No reconsultar el mismo recurso |
| Respuestas de tools idempotentes de solo lectura (TTL corto) | Bajar latencia y costo serverless |

### 10.2 Reducción adicional de reasoning

- Plantillas de “checklist” para alta de cotización (pedir todos los campos en un solo mensaje).  
- Respuestas de tool aún más compactas en el API (`fields` selectivos).  
- Límite duro de tool-calls por turno en el orquestador.

---

## 11. Conclusiones

1. **Implementado y medido:** compactar `instruction.json` + filtros/`buscar_*`/`limit` en backend.  
2. **Impacto principal:** consultas que costaban ~60k–70k tokens de entrada bajaron a ~3k–4k (~95% menos), con más tools disponibles.  
3. **Costo:** con GPT-4.1-mini, un turno “pesado” previo (~$0.027) vs uno optimizado (~$0.001) muestra el valor FinOps de no sobreprocesar en el LLM.  
4. **Estabilidad:** se mitiga el patrón que provocó *rate limit* al encadenar consultas.  
5. **Pendiente (propuesta):** *small-first* multi-modelo + cache de lecturas; no forman parte del runtime actual.

---

## 12. Relación con otros entregables

| Documento | Relación |
|-----------|----------|
| `Tools_NexaEnergi.md` | Contrato y reglas que habilitan menos tokens por tool |
| `Casos_de_Uso_NexaEnergi.md` | Mismos flujos, con menos steps tras la optimización |
| `Proyecto3_Agentes_Serverless_Tools.md` | Cumple el punto 10 (costos, ReAct, estrategias, comparación de modelos) |
