<?php

use App\Models\Ingreso;

test('el dashboard calcula las cifras de los datos de ejemplo y enlaza los procesos', function () {
    expect(Ingreso::resumen())->toMatchArray(['solicitudes' => 8, 'seleccionados' => 6, 'matriculados' => 1, 'por_matricular' => 5, 'entrevistados' => 5, 'ppi_aprobados' => 3, 'ppi_rechazados' => 1, 'ppi_esperando' => 1]);

    $this->get(route('inicio'))
        ->assertOk()
        ->assertSee('Solicitudes recibidas')
        ->assertSee('de 25')
        ->assertSee('Embudo del ingreso')
        ->assertSee('Respuestas de Compassion')
        ->assertSee('Cupos del período')
        ->assertSee('Muestra de la paleta')
        ->assertSee('bg-exito', false)
        ->assertSee('width: 100%', false)
        ->assertSee('Pendientes de matrícula')
        ->assertSee(route('matricula.index'), false)
        ->assertSee(route('cierre.index'), false);
});
