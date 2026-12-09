<?php

use App\Http\Controllers\EntrevistaController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\MatriculaController;
use App\Http\Controllers\OrganizacionController;
use App\Http\Controllers\PpiController;
use App\Http\Controllers\ServiciosController;
use App\Http\Controllers\SolicitudController;
use App\Http\Middleware\UsuarioDePrueba;
use Illuminate\Support\Facades\Route;

Route::get('/', InicioController::class)->middleware(UsuarioDePrueba::class)->name('inicio');

Route::view('/muestra', 'muestra')->name('muestra');
Route::view('/apariencia', 'apariencia')->name('apariencia');

Route::prefix('ingreso')->middleware(UsuarioDePrueba::class)->group(function () {
    Route::controller(SolicitudController::class)->prefix('solicitudes')->name('solicitudes.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/crear', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::patch('/convocatoria', 'convocatoria')->name('convocatoria');
        Route::get('/{solicitud}/expediente', 'expediente')->name('expediente.edit');
        Route::patch('/{solicitud}/expediente', 'completarExpediente')->name('expediente');
        Route::patch('/{solicitud}/seleccion', 'seleccionar')->name('seleccion');
    });

    Route::controller(EntrevistaController::class)->prefix('entrevistas')->name('entrevistas.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{solicitud}', 'show')->name('show');
        Route::post('/{solicitud}', 'store')->name('store');
    });

    Route::controller(PpiController::class)->prefix('ppi')->name('ppi.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{solicitud}', 'show')->name('show');
        Route::post('/{solicitud}/envio', 'envio')->name('envio');
        Route::post('/{solicitud}/respuesta', 'respuesta')->name('respuesta');
    });

    Route::controller(MatriculaController::class)->prefix('matricula')->name('matricula.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{solicitud}', 'create')->name('create');
        Route::post('/{solicitud}/revisar', 'revisar')->name('revisar');
        Route::post('/{solicitud}', 'store')->name('store');
        Route::get('/{solicitud}/cancelar', 'cancelar')->name('cancelar');
    });
});

Route::controller(OrganizacionController::class)->prefix('organizacion')->group(function () {
    Route::get('/programas', 'programas')->name('programas.index');
    Route::get('/actividades', 'actividades')->name('actividades.index');
    Route::get('/asistencia', 'asistencia')->name('asistencia.index');
    Route::get('/transporte', 'transporte')->name('transporte.index');
});

foreach (['familia', 'cocina', 'salud', 'reembolsos', 'ayudas', 'patrocinio', 'iglesia', 'seguimiento', 'resultados', 'continuidad', 'cierre'] as $clave) {
    Route::get("/servicios/{$clave}", [ServiciosController::class, 'mostrar'])->defaults('clave', $clave)->name("{$clave}.index");
}
