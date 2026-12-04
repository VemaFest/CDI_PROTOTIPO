<?php

use Illuminate\Support\Facades\File;

/**
 * Devuelve las variables --cdi-* declaradas dentro del bloque CSS indicado.
 *
 * @return array<string, string>
 */
function variablesDePaleta(string $selector): array
{
    $css = File::get(resource_path('css/paleta.css'));

    preg_match('/'.preg_quote($selector, '/').'\s*\{([^}]*)\}/', $css, $bloque);

    preg_match_all('/--cdi-([a-z]+):\s*(#[0-9a-fA-F]{6})/', $bloque[1] ?? '', $coincidencias, PREG_SET_ORDER);

    return collect($coincidencias)->mapWithKeys(fn (array $c): array => [$c[1] => $c[2]])->all();
}

function luminanciaRelativa(string $hex): float
{
    $canales = array_map(function (string $par): float {
        $valor = hexdec($par) / 255;

        return $valor <= 0.03928 ? $valor / 12.92 : (($valor + 0.055) / 1.055) ** 2.4;
    }, str_split(ltrim($hex, '#'), 2));

    return 0.2126 * $canales[0] + 0.7152 * $canales[1] + 0.0722 * $canales[2];
}

function relacionDeContraste(string $colorA, string $colorB): float
{
    $luminancias = [luminanciaRelativa($colorA), luminanciaRelativa($colorB)];

    return (max($luminancias) + 0.05) / (min($luminancias) + 0.05);
}

test('la página de inicio responde y muestra el botón de tema', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('data-cambiar-tema', false)
        ->assertSee('Acción principal');
});

test('ninguna vista contiene códigos de color HEX', function () {
    $vistasConHex = collect(File::allFiles(resource_path('views')))
        ->filter(fn (SplFileInfo $archivo): bool => str_ends_with($archivo->getFilename(), '.blade.php'))
        ->filter(fn (SplFileInfo $archivo): bool => preg_match('/#[0-9a-fA-F]{3,8}\b/', File::get($archivo->getPathname())) === 1)
        ->map(fn (SplFileInfo $archivo): string => $archivo->getRelativePathname())
        ->values()
        ->all();

    expect($vistasConHex)->toBe([]);
});

test('el texto del botón primario tiene contraste AA en modo claro y oscuro', function (string $selector) {
    $paleta = variablesDePaleta($selector);

    expect($paleta)->toHaveKeys(['primario', 'superficie'])
        ->and(relacionDeContraste($paleta['primario'], $paleta['superficie']))->toBeGreaterThanOrEqual(4.5);
})->with([
    'claro' => ':root',
    'oscuro' => '.dark',
]);
