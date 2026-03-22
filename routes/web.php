<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UsuarioController;

Route::get('/', function () {
    return view('welcome');
});

// Auth routes
Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'authenticate'])->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthController::class, 'store'])->name('register.submit');

Route::post('/logout',  [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Paciente registration
    Route::get('/registrar',  [PacienteController::class, 'create'])->name('pacientes.create');
    Route::post('/registrar', [PacienteController::class, 'store'])->name('pacientes.store');

    // Consultar pacientes
    Route::get('/consultar',        [ConsultaController::class, 'index'])->name('consultar');
    Route::get('/consultar/buscar', [ConsultaController::class, 'buscar'])->name('consultar.buscar');
    Route::get('/consultar/reporte/{id}', [ConsultaController::class, 'reporte'])->name('consultar.reporte');

    // Reportes Estadísticos
    Route::get('/reportes',       [ReporteController::class, 'index'])->name('reportes');
    Route::get('/reportes/pdf',   [ReporteController::class, 'exportPdf'])->name('reportes.pdf');
    Route::get('/reportes/excel', [ReporteController::class, 'exportExcel'])->name('reportes.excel');
    // API: Analysis types
    Route::get('/api/analisis',  [PacienteController::class, 'getAnalisis']);
    Route::post('/api/analisis', [PacienteController::class, 'addAnalisis']);

    // User Management (Admin Only)
    Route::middleware(\App\Http\Middleware\CheckAdmin::class)->group(function () {
        Route::get('/usuarios',               [UsuarioController::class, 'index'])->name('usuarios');
        Route::post('/usuarios',              [UsuarioController::class, 'store'])->name('usuarios.store');
        Route::put('/usuarios/{id}',          [UsuarioController::class, 'update'])->name('usuarios.update');
        Route::delete('/usuarios/{id}',       [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
    });
});
