<?php

use App\Models\Ingreso;

test('la lista muestra la acción solo a los candidatos habilitados', function () {
    $this->get(route('matricula.index'))
        ->assertOk()
        ->assertSee('Registrar matrícula<span class="sr-only"> de Solicitante de ejemplo 1', false)
        ->assertDontSee('Registrar matrícula<span class="sr-only"> de Solicitante de ejemplo 3', false)
        ->assertSee('Resolución no habilitante')
        ->assertSee('Matrícula activa')
        ->assertSee('Matrículas registradas');
});

test('el formulario muestra la resolución y pide código y correlativo', function () {
    $this->get(route('matricula.create', 1))
        ->assertOk()
        ->assertSee('Resolución y expediente')
        ->assertSee('Código del participante')
        ->assertSee('value="2"', false)
        ->assertDontSee('cuestión pendiente');
});

test('A1 y A2: no muestra el formulario y rechaza el alta', function (int $expediente) {
    $this->get(route('matricula.create', $expediente))->assertOk()->assertSee('No procede la matrícula')->assertDontSee('Revisar y confirmar');

    $this->post(route('matricula.store', $expediente), ['codigo' => 'Nuevo', 'correlativo' => 9])
        ->assertRedirect(route('matricula.index'))
        ->assertSessionHas('error');

    expect(Ingreso::expediente($expediente)['matricula']['codigo'] ?? null)->not->toBe('Nuevo');
})->with([3, 4, 5]);

test('revisar pide confirmación sin guardar (RN-03)', function () {
    $this->post(route('matricula.revisar', 1), ['codigo' => 'Nuevo-1', 'correlativo' => 2])
        ->assertOk()
        ->assertSee('Confirmar matrícula');

    expect(Ingreso::expediente(1)['matricula'])->toBeNull();
});

test('la validación rechaza datos vacíos o repetidos', function () {
    $this->post(route('matricula.revisar', 1), ['codigo' => '', 'correlativo' => 0])
        ->assertSessionHasErrors(['codigo', 'correlativo']);

    $this->post(route('matricula.revisar', 1), ['codigo' => 'Ejemplo-5', 'correlativo' => 1])
        ->assertSessionHasErrors(['codigo' => 'Ese código ya pertenece a otra matrícula.']);
});

test('confirmar registra la matrícula una sola vez (RN-02)', function () {
    $this->post(route('matricula.store', 1), ['codigo' => 'Nuevo-1', 'correlativo' => 2])
        ->assertRedirect(route('matricula.index'))
        ->assertSessionHas('exito');

    expect(Ingreso::expediente(1)['matricula'])->toMatchArray(['codigo' => 'Nuevo-1', 'correlativo' => 2]);

    $this->post(route('matricula.store', 1), ['codigo' => 'Nuevo-2', 'correlativo' => 3])->assertSessionHas('error');

    expect(Ingreso::expediente(1)['matricula']['codigo'])->toBe('Nuevo-1');
});

test('cancelar avisa que no se guardó nada (A3)', function () {
    $this->get(route('matricula.cancelar', 1))->assertRedirect(route('matricula.index'));

    $this->get(route('matricula.index'))->assertSee('Se canceló la matrícula de Solicitante de ejemplo 1. No se guardó nada.');
    expect(Ingreso::expediente(1)['matricula'])->toBeNull();
});
