<?php

use App\Http\Controllers\CuentaController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\SolicitudController;
use Illuminate\Support\Facades\Route;

// El catálogo es público. Las operaciones que cambian datos usan POST.
Route::get('/', [ServicioController::class, 'inicio']);
Route::get('/ingresar', [CuentaController::class, 'formulario'])->name('login');
Route::post('/ingresar', [CuentaController::class, 'ingresar']);
Route::post('/registro', [CuentaController::class, 'registro']);

Route::get('/perfil/{id}', [CuentaController::class, 'perfil'])->whereNumber('id');
Route::post('/perfil', [CuentaController::class, 'guardarPerfil'])->middleware('auth');

// Laravel comprueba la sesión antes de ejecutar estas funciones.
Route::middleware('auth')->group(function () {
    Route::post('/salir', [CuentaController::class, 'salir']);
    Route::get('/avisos', [SolicitudController::class, 'avisos']);
    Route::post('/avisos/{id}', [SolicitudController::class, 'leer']);
    Route::view('/publicar', 'publicar');
    Route::post('/publicar', [ServicioController::class, 'publicar']);
    Route::post('/pedir/{id}', [SolicitudController::class, 'pedir']);
    Route::get('/panel', [SolicitudController::class, 'panel']);
    Route::post('/responder/{id}', [SolicitudController::class, 'responder']);
});


