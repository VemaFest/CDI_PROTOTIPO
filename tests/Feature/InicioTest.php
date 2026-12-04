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
        ->assertSeeInOrder(['Qué sigue hoy', 'Ingreso del período', 'Gráficos'])
        ->assertSee('Seleccionados por matricular')
        ->assertDontSee('Accesos directos')
        ->assertDontSee('1 pendientes')
        ->assertDontSee('Muestra de la paleta')
        ->assertSee('bg-exito', false)
        ->assertSee('width: 100%', false)
        ->assertSee('Pendientes de matrícula')
        ->assertSee(route('matricula.index'), false);
});

test('el dashboard usa el singular cuando la cifra es 1', function () {
    $this->get(route('inicio'))
        ->assertSee('Expediente por completar')
        ->assertDontSee('Expedientes por completar')
        ->assertSee('Matriculado')
        ->assertSee('Rechazada');
});

test('la muestra de la paleta vive en Apariencia', function () {
    $this->get(route('apariencia'))->assertOk()->assertSee('Muestra de la paleta')->assertSee('data-token="primario"', false);
});

test('el menú pone Inicio arriba y despliega solo el grupo activo', function () {
    $abiertos = fn (string $ruta): int => preg_match_all('/<details[^>]*\sopen[\s>]/', $this->get($ruta)->getContent());

    $this->get(route('matricula.index'))->assertSeeInOrder(['>Inicio<', 'Ingreso', 'Organización y actividades', 'Apariencia'], false);

    expect($abiertos(route('matricula.index')))->toBe(1)
        ->and($abiertos(route('inicio')))->toBe(0);
});

test('restablecer pide confirmación antes de enviar el formulario', function () {
    $this->get(route('solicitudes.index'))
        ->assertSee('data-abrir-dialogo="confirmar-restablecer"', false)
        ->assertSee('¿Restablecer los datos de ejemplo?');
});
