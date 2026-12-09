<?php

use App\Models\Ingreso;
use App\Models\Persona;
use App\Models\Solicitud;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(fn () => sembrarIngreso());

function datosDeSolicitud(array $cambios = []): array
{
    return [
        'correlativo' => 'S-09',
        'fecha_recepcion' => today()->toDateString(),
        'id_colaborador_receptor' => array_key_first(Ingreso::colaboradores()),
        'dni' => '0801201900001',
        'primer_nombre' => 'Candidato',
        'primer_apellido' => 'Nuevo',
        'cuidador_primer_nombre' => 'Cuidador',
        'cuidador_primer_apellido' => 'Nuevo',
        'id_parentesco' => 1,
        'id_comunidad' => 1,
        'direccion' => 'Dirección de prueba',
        ...$cambios,
    ];
}

test('la lista muestra la convocatoria, el cupo y las acciones', function () {
    $this->get(route('solicitudes.index'))
        ->assertOk()
        ->assertSee('Convocatoria de matrícula')
        ->assertSee('6 de 25')
        ->assertSee('Completar expediente')
        ->assertSee('Confirmar selección')
        ->assertSeeInOrder(['Solicitante de ejemplo 8', 'Solicitante de ejemplo 7', 'Solicitante de ejemplo 1']);
});

test('el formulario guarda persona, hogar, vínculo y solicitud con auditoría', function () {
    $this->get(route('solicitudes.create'))->assertOk()->assertSee('Parentesco con el candidato')->assertSee('name="minutos_traslado"', false);

    $this->post(route('solicitudes.store'), datosDeSolicitud())->assertSessionHasNoErrors()->assertRedirect(route('solicitudes.index'));

    $solicitud = Solicitud::where('correlativo', 'S-09')->sole();

    expect($solicitud->candidato->nombre_completo)->toBe('Candidato Nuevo')
        ->and($solicitud->vinculo()->cuidador->nombre_completo)->toBe('Cuidador Nuevo')
        ->and($solicitud->created_by)->not->toBeNull()
        ->and($solicitud->expedienteCompleto())->toBeFalse();
});

test('valida DNI, valoración, correlativo repetido y no guarda nada', function () {
    $personas = Persona::count();

    $this->post(route('solicitudes.store'), datosDeSolicitud(['correlativo' => 'S-01', 'dni' => '123', 'valoracion_espiritual' => 11]))
        ->assertSessionHasErrors(['correlativo', 'dni', 'valoracion_espiritual']);

    expect(Persona::count())->toBe($personas);
});

test('no se registran solicitudes con la convocatoria cerrada', function () {
    $this->patch(route('solicitudes.convocatoria'));

    $this->get(route('solicitudes.create'))->assertRedirect(route('solicitudes.index'));
    $this->post(route('solicitudes.store'), datosDeSolicitud())->assertSessionHas('error');
});

test('solo se selecciona con el expediente completo', function () {
    $this->patch(route('solicitudes.seleccion', solicitud(8)))->assertSessionHas('error');

    $this->get(route('solicitudes.expediente.edit', solicitud(8)))->assertOk();
    $this->patch(route('solicitudes.expediente', solicitud(8)), ['fecha_nacimiento' => '2019-05-01', 'id_sexo' => 1, 'minutos_traslado' => 10, 'valoracion_espiritual' => 7])
        ->assertSessionHas('exito');

    $this->patch(route('solicitudes.seleccion', solicitud(8)))->assertSessionHas('exito');
    $this->get(route('solicitudes.index'))->assertSee('7 de 25');
});

test('fuera de local las pantallas con datos quedan cerradas', function () {
    app()->detectEnvironment(fn () => 'production');

    $this->get(route('solicitudes.index'))->assertForbidden();
});
