<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\SistemaController;
use App\Http\Controllers\System\CatUsuarioController;
use App\Http\Controllers\Agentes\AgentLogController;
use App\Http\Controllers\Agentes\TempCotizacionMailController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Rutas de inicio de sesion
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::get('/login', [LoginController::class, 'showLoginForm']);
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
// Rutas de funciones principales del sistema
// Mostrar PDFs
Route::get('/Documentos/Pdfs', [SistemaController::class, 'mostrarDocumentoPdf'])->name('documentos.pdf')->middleware('signed');

Route::resource('usuarios', CatUsuarioController::class)->names('sys_usuarios')->middleware('auth');

Route::get('/admin-run-tasks', function () {
    Artisan::call('db:seed', ['--force' => true]);
    return "<h3> Seeders ejecutados correctamente</h3>";
});

Route::get('/admin-seed-servicios', function () {
    Artisan::call('db:seed', [
        '--class' => 'Database\\Seeders\\CotServiciosSeeder',
        '--force' => true,
    ]);

    return '<h3>Seeder de servicios ejecutado correctamente</h3>';
});

// TEMPORAL: ver log de herramientas del agente (storage/logs/agentes-YYYY-MM-DD.log)
Route::get('/temp/agentes-log', [AgentLogController::class, 'show'])
    ->middleware('auth')
    ->name('temp.agentes-log');

// TEMPORAL: probar envío de correo de cotización por ID
Route::middleware('auth')->group(function () {
    Route::get('/temp/enviar-correo-cotizacion', [TempCotizacionMailController::class, 'form'])
        ->name('temp.enviar-correo-cotizacion.form');
    Route::post('/temp/enviar-correo-cotizacion', [TempCotizacionMailController::class, 'enviar'])
        ->name('temp.enviar-correo-cotizacion');
});
