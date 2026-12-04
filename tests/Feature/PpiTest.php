<?php

test('la lista del PPI muestra a los entrevistados con su estado', function () {
    $this->get(route('ppi.index'))
        ->assertOk()
        ->assertSee('Aprobado')
        ->assertSee('Rechazado')
        ->assertSee('Registrar respuesta')
        ->assertDontSee('Solicitante de ejemplo 6');
});

test('el historial registra el envío y la respuesta de Compassion', function () {
    $this->post(route('entrevistas.store', 6), ['fecha' => now()->toDateString(), 'entrevistador' => 'Tutor de ejemplo']);

    $this->get(route('ppi.show', 6))->assertOk()->assertSee('Registrar envío al facilitador');

    $this->post(route('ppi.envio', 6))->assertSessionHas('exito');
    $this->post(route('ppi.envio', 6))->assertSessionHas('error');
    $this->post(route('ppi.respuesta', 6), ['resultado' => 'aprobado'])->assertSessionHas('exito');

    $this->get(route('ppi.show', 6))->assertSee('PPI enviado al facilitador.')->assertSee('Respuesta de Compassion: aprobado.');
});
