<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(fn () => sembrarIngreso());

function datosDeEntrevista(): array
{
    $vinculo = solicitud(6)->vinculo();

    return [
        'fecha_entrevista' => today()->toDateString(),
        'id_colaborador_entrevistador' => solicitud(6)->id_colaborador_receptor,
        'id_cuidador_informante' => $vinculo->id_cuidador,
        'version_formulario' => 'Honduras 2019',
    ];
}

test('la lista muestra solo a los seleccionados', function () {
    $this->get(route('entrevistas.index'))
        ->assertOk()
        ->assertSee('Solicitante de ejemplo 6')
        ->assertDontSee('Solicitante de ejemplo 7');
});

test('registra la entrevista y sus archivos en disco privado una sola vez', function () {
    Storage::fake('local');
    $this->get(route('entrevistas.show', solicitud(6)))->assertOk()->assertSee('Registrar entrevista y ficha PPI');

    $this->post(route('entrevistas.store', solicitud(6)), [...datosDeEntrevista(), 'archivo_ppi' => UploadedFile::fake()->create('ppi.pdf', 10, 'application/pdf')])
        ->assertSessionHasNoErrors();

    $rutas = solicitud(6)->entrevista->rutasArchivo;
    Storage::disk('local')->assertExists($rutas->archivo_ppi);
    expect($rutas->carga_archivo_ppi_en)->not->toBeNull()->and($rutas->foto_vivienda)->toBeNull();

    $this->get(route('entrevistas.show', solicitud(6)))->assertSee('Registrada')->assertDontSee('Registrar entrevista y ficha PPI');
    $this->post(route('entrevistas.store', solicitud(6)), datosDeEntrevista())->assertSessionHas('error');
});

test('rechaza un informante ajeno y una fecha futura', function () {
    $this->post(route('entrevistas.store', solicitud(6)), [...datosDeEntrevista(), 'id_cuidador_informante' => 1, 'fecha_entrevista' => today()->addDay()->toDateString()])
        ->assertSessionHasErrors(['id_cuidador_informante', 'fecha_entrevista']);

    expect(solicitud(6)->entrevista)->toBeNull();
});

test('un candidato no seleccionado no tiene expediente de entrevista', function () {
    $this->get(route('entrevistas.show', solicitud(7)))->assertNotFound();
});
