<?php

use App\Http\Controllers\Agentes\ClienteController;
use App\Http\Controllers\Agentes\CotizacionController;
use App\Http\Controllers\Agentes\ProductoController;
use App\Http\Controllers\Agentes\ServiciosController;
use App\Http\Controllers\Agentes\TarifaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make sure to create something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::prefix('v1/agent')->group(function () {

        Route::get('/health', function () {
            return response()->json([
                'success' => true,
                'data' => [
                    'service' => 'NexaEnergi',
                    'status' => 'online',
                    'version' => '1.0.0',
                ],
            ]);
        });

        Route::put('clientes', [ClienteController::class, 'update']);
        Route::patch('clientes', [ClienteController::class, 'update']);
        Route::delete('clientes', [ClienteController::class, 'destroy']);

        Route::put('productos', [ProductoController::class, 'update']);
        Route::patch('productos', [ProductoController::class, 'update']);
        Route::delete('productos', [ProductoController::class, 'destroy']);

        Route::put('tarifas', [TarifaController::class, 'update']);
        Route::patch('tarifas', [TarifaController::class, 'update']);

        Route::put('cotizaciones', [CotizacionController::class, 'update']);
        Route::patch('cotizaciones', [CotizacionController::class, 'update']);

        Route::apiResource('clientes', ClienteController::class);
        Route::apiResource('productos', ProductoController::class);
        Route::apiResource('tarifas', TarifaController::class)->only(['index', 'show', 'update']);
        Route::apiResource('servicios', ServiciosController::class)->only(['index', 'show']);

        Route::get('cotizaciones', [CotizacionController::class, 'index']);
        Route::post('cotizaciones', [CotizacionController::class, 'store']);
        Route::get('cotizaciones/{cotizacion}', [CotizacionController::class, 'show']);
        Route::put('cotizaciones/{cotizacion}', [CotizacionController::class, 'update']);
        Route::patch('cotizaciones/{cotizacion}', [CotizacionController::class, 'update']);
        Route::post('cotizaciones/{cotizacion}/panel', [CotizacionController::class, 'registrarPanel']);
        Route::post('cotizaciones/{cotizacion}/inversor', [CotizacionController::class, 'registrarInversor']);
        Route::post('cotizaciones/{cotizacion}/finalizar', [CotizacionController::class, 'finalizar']);
        Route::post('cotizaciones/{cotizacion}/pdf', [CotizacionController::class, 'generarPdf']);
        Route::post('cotizaciones/{cotizacion}/enviar-correo', [CotizacionController::class, 'enviarCorreo']);
    });
