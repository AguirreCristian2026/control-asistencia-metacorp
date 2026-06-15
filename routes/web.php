<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuardiaController;
use App\Http\Controllers\PuntoServicioController;
use App\Http\Controllers\TurnoController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\GuardiaDashboardController;

// Página de bienvenida
Route::get('/', function () {
    return view('welcome');
});

// Autenticación generada por Laravel UI
Auth::routes();

// Dashboard principal
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Rutas protegidas para administradores
Route::middleware(['auth'])->group(function () {
    Route::resource('guardias', GuardiaController::class);
    Route::resource('puntos-servicio', PuntoServicioController::class);
    Route::resource('turnos', TurnoController::class);
    Route::get('/asistencias', [AsistenciaController::class, 'index'])->name('asistencias.index');
    Route::get('/puntos-servicio/toggle/{id}', [PuntoServicioController::class, 'toggleActivo'])->name('puntos-servicio.toggle');
    Route::put('/guardias/{id}/actualizar-horario', [GuardiaController::class, 'actualizarHorario'])->name('guardias.actualizar-horario');
});

// Rutas de login para guardia (sin autenticación)
Route::prefix('guardia')->name('guardia.')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\GuardiaLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\GuardiaLoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [App\Http\Controllers\Auth\GuardiaLoginController::class, 'logout'])->name('logout');
});

// Rutas protegidas para guardias (requieren autenticación y rol guardia)
Route::middleware(['auth', 'guardia'])->prefix('guardia')->name('guardia.')->group(function () {
    Route::get('/dashboard', [GuardiaDashboardController::class, 'dashboard'])->name('dashboard');
    Route::post('/registrar-entrada', [GuardiaDashboardController::class, 'registrarEntrada'])->name('registrar.entrada');
    Route::post('/registrar-salida', [GuardiaDashboardController::class, 'registrarSalida'])->name('registrar.salida');
    Route::get('/historial', [GuardiaDashboardController::class, 'historial'])->name('historial');
});