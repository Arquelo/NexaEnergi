<?php

use App\Http\Controllers\Azure\AgentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas del módulo Azure / Asistente IA
|--------------------------------------------------------------------------
|
| POST /agent/chat → agent.chat → AgentController@chat
|
*/

Route::middleware(['auth'])
    ->prefix('agent')
    ->name('agent.')
    ->group(function () {
        Route::get('/', [AgentController::class, 'index'])->name('index');

        Route::get('/rendimiento', [AgentController::class, 'rendimiento'])->name('rendimiento');

        Route::get('/acciones', [AgentController::class, 'acciones'])->name('acciones');

        Route::get('/conversaciones', [AgentController::class, 'conversaciones'])
            ->name('conversaciones');

        Route::get('/conversaciones/{conversacion}', [AgentController::class, 'mostrarConversacion'])
            ->whereNumber('conversacion')
            ->name('conversaciones.show');

        Route::post('/chat', [AgentController::class, 'chat'])
            ->middleware('throttle:20,1')
            ->name('chat');
    });
