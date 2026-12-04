<?php

test('cada pantalla de organización y actividades carga y se enlaza en el menú', function (string $ruta, string $texto) {
    $this->get(route($ruta))
        ->assertOk()
        ->assertSee($texto)
        ->assertSee(route($ruta), false);
})->with([
    'programas' => ['programas.index', 'Asignaciones por sección'],
    'actividades' => ['actividades.index', 'Calendario de sesiones'],
    'asistencia' => ['asistencia.index', 'Totales de la sesión'],
    'transporte' => ['transporte.index', 'Recorrido de ida'],
]);
