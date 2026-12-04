<?php

use App\Http\Controllers\EntrevistaController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\MatriculaController;
use App\Http\Controllers\OrganizacionController;
use App\Http\Controllers\PpiController;
use App\Http\Controllers\ServiciosController;
use App\Http\Controllers\SolicitudController;
use App\Models\Ingreso;
use Illuminate\Support\Facades\Route;

Route::get('/', InicioController::class)->name('inicio');

Route::view('/muestra', 'muestra')->name('muestra');
Route::view('/apariencia', 'apariencia')->name('apariencia');

Route::prefix('ingreso')->whereNumber('expediente')->group(function () {
    Route::controller(SolicitudController::class)->prefix('solicitudes')->name('solicitudes.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/crear', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::patch('/convocatoria', 'convocatoria')->name('convocatoria');
        Route::patch('/{expediente}/expediente', 'completarExpediente')->name('expediente');
        Route::patch('/{expediente}/seleccion', 'seleccionar')->name('seleccion');
    });

    Route::controller(EntrevistaController::class)->prefix('entrevistas')->name('entrevistas.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{expediente}', 'show')->name('show');
        Route::post('/{expediente}', 'store')->name('store');
    });

    Route::controller(PpiController::class)->prefix('ppi')->name('ppi.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{expediente}', 'show')->name('show');
        Route::post('/{expediente}/envio', 'envio')->name('envio');
        Route::post('/{expediente}/respuesta', 'respuesta')->name('respuesta');
    });

    Route::controller(MatriculaController::class)->prefix('matricula')->name('matricula.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{expediente}', 'create')->name('create');
        Route::post('/{expediente}/revisar', 'revisar')->name('revisar');
        Route::post('/{expediente}', 'store')->name('store');
        Route::get('/{expediente}/cancelar', 'cancelar')->name('cancelar');
    });

    Route::post('/restablecer', function () {
        Ingreso::restablecer();

        return back()->with('exito', 'Se restablecieron los datos de ejemplo.');
    })->name('ingreso.restablecer');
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
