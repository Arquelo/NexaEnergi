# KPIs — NexaEnergi

KPIs operativos del agente administrativo (chat + tools serverless + workflow durable).

## KPIs definidos

| KPI | Cómo se calcula | Fuente | Meta operativa |
|-----|------------------|--------|----------------|
| Task Success Rate | `(turnos completados / turnos totales) * 100` | Foundry Seguimientos | >= 90% en flujos smoke |
| Tool-Call Success Rate (infra) | `(invocaciones Function OK / invocaciones totales) * 100` | Log stream / App Insights | >= 95% |
| Tool-Call Success Rate (negocio) | `(resultado=exito / llamadas API agentes) * 100` | `agentes.log` | >= 90% |
| Latencia de resolución | `promedio segundos por turno` | Foundry Seguimientos | <= 8s en consultas simples |
| Tiempo promedio petición básica (sin tool) | `promedio segundos en turnos tipo saludo/FAQ sin action` | Foundry Seguimientos (trazas sin tool-call) | <= 3s |
| Tiempo promedio por tool | `promedio segundos desde tool-call hasta respuesta de tool` | App Insights / Log stream Functions + correlación Foundry | <= 5s por tool estándar |
| Tiempo promedio por workflow | `promedio segundos desde start hasta completed/failed` | Durable Functions (status/orchestration logs) | <= 20–40s en cierre cotización |
| Pasos promedio por tarea | `tools o acciones por solicitud` | Seguimientos + historial conversación | 1–3 pasos en consultas normales |
| Errores manejados correctamente | `% errores con mensaje claro sin caída` | Foundry + `agentes.log` | 100% errores controlados |

## Lectura rápida actual

- Las pruebas y resultados muestran **alta estabilidad** en tools después de ajustar storage/config.
- La optimización de contrato y filtros redujo tokens y ayudó a bajar latencia/costo.
- El workflow durable de cierre (finalizar → PDF → correo) cubre el caso multi-paso con trazabilidad.

Referencias: `Resultados_NexaEnergi.md`, `Observabilidad_NexaEnergi.md`, `Pruebas_NexaEnergi.md`.
