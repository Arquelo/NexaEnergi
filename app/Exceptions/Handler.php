<?php

namespace App\Exceptions;

use App\Exceptions\Agentes\AgentApiErrorResponse;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * El API de agentes responde con message/errors legibles en lugar del 404 de Laravel.
     */
    public function render($request, Throwable $e)
    {
        $agentResponse = app(AgentApiErrorResponse::class)->toResponse($request, $e);
        if ($agentResponse !== null) {
            return $agentResponse;
        }

        return parent::render($request, $e);
    }
}
