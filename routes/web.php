<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ModeracionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LikeController;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\EnsureEmailVerified;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Página principal - Reportes públicos
Route::get('/', [ReporteController::class, 'publicos'])->name('home');

// ==================== AUTENTICACIÓN ====================
Route::middleware('guest')->group(function () {
    Route::get('/registro', [AuthController::class, 'showRegisterForm'])->name('registro');
    Route::post('/registro', [AuthController::class, 'register'])->name('registro.submit');
    
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Verificación de email (accesible sin login completo)
Route::get('/verificar', [AuthController::class, 'showVerifyForm'])->name('verificar.form');
Route::post('/verificar', [AuthController::class, 'verify'])->name('verificar.submit');
Route::post('/verificar/reenviar', [AuthController::class, 'resendCode'])->name('verificar.reenviar');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ==================== RUTAS AUTENTICADAS ====================
Route::middleware(['auth', EnsureEmailVerified::class])->group(function () {
    
    // Dashboard (Feed principal)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Perfil del usuario
    Route::get('/perfil', [DashboardController::class, 'perfil'])->name('perfil');
    
    // Reportes del usuario
    Route::resource('reportes', ReporteController::class);
    
    // Sistema de likes (AJAX)
    Route::post('/reportes/{reporte}/votar', [LikeController::class, 'votar'])->name('reportes.votar');
    Route::delete('/reportes/{reporte}/votar', [LikeController::class, 'quitar'])->name('reportes.quitar-voto');
});

// ==================== MODERADORES ====================
Route::middleware(['auth', EnsureEmailVerified::class, CheckRole::class.':admin,moderador'])
    ->prefix('moderacion')
    ->name('moderacion.')
    ->group(function () {
        Route::get('/', [ModeracionController::class, 'index'])->name('index');
        Route::get('/{reporte}', [ModeracionController::class, 'show'])->name('show');
        Route::post('/{reporte}/aprobar', [ModeracionController::class, 'aprobar'])->name('aprobar');
        Route::post('/{reporte}/rechazar', [ModeracionController::class, 'rechazar'])->name('rechazar');
        Route::post('/{reporte}/archivar', [ModeracionController::class, 'archivar'])->name('archivar');
        Route::post('/{reporte}/restaurar', [ModeracionController::class, 'restaurar'])->name('restaurar');
    });

// ==================== ADMINISTRADORES ====================
Route::middleware(['auth', EnsureEmailVerified::class, CheckRole::class.':admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::get('/chart-data', [DashboardController::class, 'chartData'])->name('chart-data');
    });
