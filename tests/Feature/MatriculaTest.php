<?php

use App\Models\Participante;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(fn () => sembrarIngreso());

function datosDeMatricula(array $cambios = []): array
{
    return ['codigo_participante' => 'Nuevo-1', 'correlativo_matricula' => '2', 'fecha_matricula' => today()->toDateString(), ...$cambios];
}

test('la lista muestra la acción solo a los candidatos habilitados', function () {
    $this->get(route('matricula.index'))
        ->assertOk()
        ->assertSee('Registrar matrícula<span class="sr-only"> de Solicitante de ejemplo 1', false)
        ->assertDontSee('Registrar matrícula<span class="sr-only"> de Solicitante de ejemplo 3', false)
        ->assertSee('Resolución no habilitante')
        ->assertSee('Matrícula activa')
        ->assertSee('Ejemplo-5');
});

test('el formulario muestra la resolución y sugiere el correlativo', function () {
    $this->get(route('matricula.create', solicitud(1)))
        ->assertOk()
        ->assertSee('Resolución y expediente')
        ->assertSee('Código del participante')
        ->assertSee('Fecha de matrícula')
        ->assertSee('value="2"', false);
});

test('A1 y A2: no muestra el formulario y rechaza el alta', function (int $caso) {
    $this->get(route('matricula.create', solicitud($caso)))->assertOk()->assertSee('No procede la matrícula')->assertDontSee('Revisar y confirmar');

    $this->post(route('matricula.store', solicitud($caso)), datosDeMatricula())
        ->assertRedirect(route('matricula.index'))
        ->assertSessionHas('error');

    expect(Participante::count())->toBe(1);
})->with([3, 4, 5]);

test('revisar pide confirmación sin guardar (RN-03)', function () {
    $this->post(route('matricula.revisar', solicitud(1)), datosDeMatricula())->assertOk()->assertSee('Confirmar matrícula');

    expect(Participante::count())->toBe(1);
});

test('la validación rechaza datos vacíos o repetidos', function () {
    $this->post(route('matricula.revisar', solicitud(1)), [])
        ->assertSessionHasErrors(['codigo_participante', 'correlativo_matricula', 'fecha_matricula']);

    $this->post(route('matricula.revisar', solicitud(1)), datosDeMatricula(['codigo_participante' => 'Ejemplo-5']))
        ->assertSessionHasErrors(['codigo_participante' => 'Ese código ya pertenece a otra matrícula.']);
});

test('confirmar registra la matrícula una sola vez (RN-02)', function () {
    $this->post(route('matricula.store', solicitud(1)), datosDeMatricula())->assertSessionHas('exito');
    $this->post(route('matricula.store', solicitud(1)), datosDeMatricula(['codigo_participante' => 'Nuevo-2']))->assertSessionHas('error');

    expect(Participante::find(solicitud(1)->id_candidato)->codigo_participante)->toBe('Nuevo-1')
        ->and(Participante::count())->toBe(2);
});

test('cancelar avisa que no se guardó nada (A3)', function () {
    $this->get(route('matricula.cancelar', solicitud(1)))->assertRedirect(route('matricula.index'));

    $this->get(route('matricula.index'))->assertSee('Se canceló la matrícula de Solicitante de ejemplo 1. No se guardó nada.');
    expect(Participante::count())->toBe(1);
});
