<?php

test('cada pantalla de servicios y seguimiento carga y se enlaza en el menú', function (string $ruta, string $texto) {
    $this->get(route($ruta))
        ->assertOk()
        ->assertSee($texto)
        ->assertSee(route($ruta), false);
})->with([
    'familia' => ['familia.index', 'Alertas por rango de edad'],
    'cocina' => ['cocina.index', 'Raciones del día'],
    'salud' => ['salud.index', 'Seguimientos pendientes'],
    'reembolsos' => ['reembolsos.index', 'Solicitudes de reembolso'],
    'ayudas' => ['ayudas.index', 'Distribución de ayudas'],
    'patrocinio' => ['patrocinio.index', 'Historial de cartas y regalos'],
    'iglesia' => ['iglesia.index', 'Participación en actividades'],
    'seguimiento' => ['seguimiento.index', 'Apoyo acordado'],
    'resultados' => ['resultados.index', 'Indicador del período'],
    'continuidad' => ['continuidad.index', 'Resoluciones del padrón'],
    'cierre' => ['cierre.index', 'Historial de cierres'],
]);
