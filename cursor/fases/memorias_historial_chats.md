# Memoria e historial de chats (IA)

## Tablas

### `ia_conversaciones`

| Campo | Rol |
|-------|-----|
| id | PK |
| usuario_id | FK → `sys_usuarios` |
| azure_conversacion_id | ID de conversación en Azure (nullable, unique) |
| titulo | Título de la conversación |
| estado | Estado de la conversación |
| ultimo_mensaje_at | Última actividad |
| created_at | Fecha de creación |
| updated_at | Última actualización |

### `ia_mensajes`

| Campo | Rol |
|-------|-----|
| id | PK |
| conversacion_id | FK → `ia_conversaciones` |
| azure_respuesta_id | ID de respuesta Azure |
| rol | Rol del mensaje (`user` / `assistant`) |
| contenido | Texto del mensaje |
| estado | Estado del procesamiento |
| modelo | Modelo utilizado |
| tokens_entrada | Tokens de entrada |
| tokens_salida | Tokens de salida |
| tokens_totales | Tokens totales |
| duracion_ms | Duración en milisegundos |
| metadatos | JSON auxiliar |
| created_at | Fecha de creación |
| updated_at | Última actualización |

### `ia_ejecuciones_herramientas`

| Campo | Rol |
|-------|-----|
| id | PK |
| mensaje_id | FK → `ia_mensajes` |
| llamada_herramienta_id | ID de la llamada a herramienta |
| nombre_herramienta | Nombre de la herramienta |
| estado | Estado de la ejecución |
| argumentos | JSON de argumentos |
| resultado | JSON de resultado |
| duracion_ms | Duración en milisegundos |
| iniciado_at | Inicio de la ejecución |
| completado_at | Fin de la ejecución |

---

## Detalle de `ia_conversaciones`

Representa cada conversación que inicia un usuario dentro de NexaEnergi.

| Campo | Tipo sugerido | Descripción |
|-------|---------------|-------------|
| id | bigint | Identificador local. |
| usuario_id | bigint | Propietario de la conversación. |
| azure_conversacion_id | varchar(255), nullable, unique | Identificador de Azure. |
| titulo | varchar(150) | Título de la conversación. |
| estado | tinyint | Estado de la conversación. |
| ultimo_mensaje_at | timestamp, nullable | Última actividad. |
| created_at | timestamp | Fecha de creación. |
| updated_at | timestamp | Última actualización. |

### Estados de conversación

| ID | Estado |
|----|--------|
| 1 | Activa |
| 2 | Archivada |
| 3 | Eliminada lógicamente |

---

## Detalle de `ia_mensajes`

Representa cada mensaje generado dentro de una conversación.

| Campo | Tipo sugerido |
|-------|---------------|
| id | bigint |
| conversacion_id | bigint |
| azure_respuesta_id | varchar(255), nullable |
| rol | varchar(20) |
| contenido | longText, nullable |
| estado | varchar(30) |
| modelo | varchar(100), nullable |
| tokens_entrada | integer, nullable |
| tokens_salida | integer, nullable |
| tokens_totales | integer, nullable |
| duracion_ms | bigint, nullable |
| metadatos | JSON, nullable |
| created_at | timestamp |
| updated_at | timestamp |

Para `rol` se usan los valores del contrato Azure: `user` y `assistant` (la UI muestra “Tú” / “Asistente”).

### Estados de mensaje

| Estado | Significado |
|--------|-------------|
| pendiente | Mensaje pendiente de procesamiento. |
| procesando | El agente está trabajando. |
| completado | Mensaje completado. |
| fallido | Error durante el procesamiento. |
| incompleto | Respuesta incompleta. |
| cancelado | Procesamiento cancelado. |

---

## Detalle de `ia_ejecuciones_herramientas`

Esta tabla se utilizará en la segunda fase para registrar las herramientas que ejecuta el agente.

Por ahora únicamente se contempla en el diseño/migración. No todos los datos (duración individual o argumentos) necesariamente estarán disponibles en la respuesta actual de Azure.

Además, se debe evitar almacenar argumentos o resultados que contengan credenciales o información confidencial innecesaria.

---

## Endpoints Azure

Actualmente se utiliza:

```text
POST /endpoint/protocols/openai/responses?api-version=v1
```

También disponible:

```text
POST /endpoint/protocols/openai/conversations?api-version=v1
```

Microsoft documenta esta operación para crear una conversación y usar después su identificador al enviar instrucciones al agente.

---

## Servicios

```text
app/
└── Services/
    └── Azure/
        ├── AzureAuthService.php
        ├── AzureAgentService.php
        ├── AzureResponseService.php
        ├── AzureConversationService.php
        └── ConversacionService.php
```

### `AzureConversationService`

Responsable de administrar conversaciones en Azure. El método `create()` presupone que `AZURE_AGENT_ENDPOINT` termina en `/responses`, sin query string.

```php
<?php

namespace App\Services\Azure;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Administra conversaciones persistentes en Azure AI.
 */
class AzureConversationService
{
    /**
     * @param AzureAuthService $authService Servicio de tokens OAuth2.
     */
    public function __construct(
        protected AzureAuthService $authService
    ) {}

    /**
     * Crea una conversación vacía en Azure.
     *
     * @return array<string, mixed>
     *
     * @throws RuntimeException
     */
    public function create(): array
    {
        // Deriva /conversations desde el endpoint /responses
    }
}
```

### Ajuste de `AzureAgentService`

```php
public function sendMessage(
    string $message,
    ?string $conversationId = null,
    ?string $previousResponseId = null
): array
```

Si hay `$conversationId`, el payload incluye `'conversation' => $conversationId`.  
`$previousResponseId` queda solo como fallback temporal.

Ejemplos:

```php
$agent->sendMessage('Hola');

$agent->sendMessage('Hola', 'conv_xxxxxxxxx');
```

### `ConversacionService`

Orquesta la persistencia local (`ia_conversaciones` / `ia_mensajes`): obtener o crear conversación, sincronizar ID Azure, registrar mensajes de usuario/asistente y actualizar `ultimo_mensaje_at`. No escribe en `ia_ejecuciones_herramientas` en esta fase.
