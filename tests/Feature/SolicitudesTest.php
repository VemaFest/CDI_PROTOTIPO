<?php

test('la lista de solicitudes muestra la convocatoria, el cupo y las acciones', function () {
    $this->get(route('solicitudes.index'))
        ->assertOk()
        ->assertSee('Convocatoria de matrícula')
        ->assertSee('Seleccionados:')
        ->assertSee('6 de 25')
        ->assertSee('Completar expediente')
        ->assertSee('Confirmar selección')
        ->assertSeeInOrder(['Solicitante de ejemplo 8', 'Solicitante de ejemplo 7', 'Solicitante de ejemplo 1']);
});

test('el formulario registra una solicitud con el expediente incompleto', function () {
    $this->get(route('solicitudes.create'))->assertOk()->assertSee('Valoración de necesidad espiritual');

    $this->post(route('solicitudes.store'), [
        'solicitante' => 'Solicitante nuevo',
        'cuidador' => 'Cuidador nuevo',
        'traslado_minutos' => 20,
        'necesidad_espiritual' => 'Alta',
    ])->assertRedirect(route('solicitudes.index'));

    $this->get(route('solicitudes.index'))->assertSee('Solicitud de Solicitante nuevo registrada.')->assertSee('Solicitante nuevo');
});

test('no se registran solicitudes con la convocatoria cerrada', function () {
    $this->patch(route('solicitudes.convocatoria'));

    $this->get(route('solicitudes.create'))->assertRedirect(route('solicitudes.index'));
    $this->post(route('solicitudes.store'), ['solicitante' => 'X'])->assertRedirect(route('solicitudes.index'));
});

test('solo se selecciona con el expediente completo', function () {
    $this->patch(route('solicitudes.seleccion', 8))->assertSessionHas('error');
    $this->patch(route('solicitudes.seleccion', 7))->assertSessionHas('exito');

    $this->get(route('solicitudes.index'))->assertSee('7 de 25');
});

test('restablecer vuelve a los datos de ejemplo', function () {
    $this->patch(route('solicitudes.seleccion', 7));

    $this->from(route('solicitudes.index'))
        ->post(route('ingreso.restablecer'))
        ->assertRedirect(route('solicitudes.index'));

    $this->get(route('solicitudes.index'))
        ->assertSee('Se restablecieron los datos de ejemplo.')
        ->assertSee('6 de 25')
        ->assertSee('Restablecer datos de ejemplo');
});
