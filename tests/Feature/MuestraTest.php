<?php

test('la muestra usa el diseño base con el menú y la matrícula activa', function () {
    $this->get(route('muestra'))
        ->assertOk()
        ->assertSee('aria-label="Procesos"', false)
        ->assertSee('Cierre anual y rendición de cuentas')
        ->assertSee('aria-current="page"', false)
        ->assertSee('Registrar matrícula')
        ->assertSee('aria-invalid="true"', false);
});
