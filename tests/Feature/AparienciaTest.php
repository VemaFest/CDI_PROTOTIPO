<?php

test('la pantalla Apariencia lista las 5 paletas, el editor de apariencias propias y se enlaza en el menú', function () {
    $this->get(route('apariencia'))
        ->assertOk()
        ->assertSee('Volver al Diseño 2')
        ->assertSee('Diseño 1 · Identidad institucional')
        ->assertSee('Diseño 5 · Grafito y dorado')
        ->assertSee('Duplicar para editar')
        ->assertSee('Mis apariencias')
        ->assertSee('Nueva apariencia')
        ->assertSee('Guardar apariencia')
        ->assertSee(route('apariencia'), false);
});

test('las paletas del manual no ofrecen editar ni eliminar', function () {
    $html = $this->get(route('apariencia'))->getContent();
    $manual = substr($html, 0, strpos($html, 'Mis apariencias'));

    expect($manual)->not->toContain('data-accion="editar"')->not->toContain('data-accion="eliminar"');
});
