<?php

use App\Models\EstadoRespuestaCompassion;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(fn () => sembrarIngreso());

test('la lista muestra a los entrevistados con su estado', function () {
    $this->get(route('ppi.index'))
        ->assertOk()
        ->assertSee('Aprobado')
        ->assertSee('Rechazado')
        ->assertSee('Registrar respuesta')
        ->assertDontSee('Solicitante de ejemplo 6');
});

test('registra el envío y la respuesta de Compassion una sola vez', function () {
    $this->post(route('entrevistas.store', solicitud(6)), [
        'fecha_entrevista' => today()->toDateString(),
        'id_colaborador_entrevistador' => solicitud(6)->id_colaborador_receptor,
        'id_cuidador_informante' => solicitud(6)->vinculo()->id_cuidador,
        'version_formulario' => 'Honduras 2019',
    ]);
    $this->get(route('ppi.show', solicitud(6)))->assertOk()->assertSee('Registrar envío al facilitador');

    $envio = ['destinatario' => 'facilitador@example.com', 'fecha_envio' => today()->toDateString()];
    $this->post(route('ppi.envio', solicitud(6)), $envio)->assertSessionHas('exito');
    $this->post(route('ppi.envio', solicitud(6)), $envio)->assertSessionHas('error');

    $respuesta = [
        'id_estado_respuesta_compassion' => EstadoRespuestaCompassion::where('codigo', 'APROBADO')->value('id_estado_respuesta_compassion'),
        'fecha_respuesta' => today()->toDateString(),
        'porcentaje_ppi' => 101,
    ];
    $this->post(route('ppi.respuesta', solicitud(6)), $respuesta)->assertSessionHasErrors('porcentaje_ppi');
    $this->post(route('ppi.respuesta', solicitud(6)), [...$respuesta, 'porcentaje_ppi' => 42.5])->assertSessionHas('exito');

    expect(solicitud(6)->estadoPpi())->toBe('aprobado');
    $this->get(route('ppi.show', solicitud(6)))->assertSee('facilitador@example.com')->assertSee('Respuesta de Compassion: aprobado.')->assertSee('42.5');
});
