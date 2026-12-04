<?php

test('la lista de entrevistas muestra solo a los seleccionados', function () {
    $this->get(route('entrevistas.index'))
        ->assertOk()
        ->assertSee('Solicitante de ejemplo 6')
        ->assertDontSee('Solicitante de ejemplo 7');
});

test('el expediente permite registrar la entrevista una sola vez', function () {
    $this->get(route('entrevistas.show', 6))->assertOk()->assertSee('Registrar entrevista y ficha PPI');

    $this->post(route('entrevistas.store', 6), ['fecha' => now()->toDateString(), 'entrevistador' => 'Tutor de ejemplo'])
        ->assertRedirect(route('entrevistas.show', 6));

    $this->get(route('entrevistas.show', 6))->assertSee('Registrada')->assertDontSee('Registrar entrevista y ficha PPI');
    $this->post(route('entrevistas.store', 6), ['fecha' => now()->toDateString(), 'entrevistador' => 'Otro'])->assertSessionHas('error');
});

test('un candidato no seleccionado no tiene expediente de entrevista', function () {
    $this->get(route('entrevistas.show', 7))->assertNotFound();
});
