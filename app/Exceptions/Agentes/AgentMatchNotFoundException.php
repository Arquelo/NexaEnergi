<?php

namespace App\Exceptions\Agentes;

use RuntimeException;

/**
 * Ningún registro coincide con los criterios de búsqueda del agente.
 */
class AgentMatchNotFoundException extends RuntimeException
{
    public function __construct(
        string $message = 'No se encontró ningún registro con los criterios indicados.'
    ) {
        parent::__construct($message);
    }
}
