<?php

use Illuminate\Support\Facades\File;

/**
 * Declaraciones --cdi-* (HEX o referencia a otra variable) del bloque CSS indicado.
 *
 * @return array<string, string>
 */
function variablesDePaleta(string $selector): array
{
    $css = str_replace("\r\n", "\n", File::get(resource_path('css/paleta.css')));

    preg_match('/(?:^|\n)'.preg_quote($selector, '/').'\s*\{([^}]*)\}/', $css, $bloque);

    preg_match_all('/--cdi-([a-z-]+):\s*(#[0-9a-fA-F]{6}|var\(--cdi-[a-z-]+\))/', $bloque[1] ?? '', $coincidencias, PREG_SET_ORDER);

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

test('la página muestra el botón de tema', function () {
    $this->get(route('apariencia'))
        ->assertOk()
        ->assertSee('data-cambiar-tema', false);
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

/**
 * Colores del Diseño 6 en un modo, con las referencias entre variables ya resueltas.
 *
 * @return array<string, string>
 */
function paletaCompleta(string $modo): array
{
    $variables = variablesDePaleta(":root,\n[data-paleta]");

    if ($modo === 'oscuro') {
        $variables = array_merge($variables, variablesDePaleta(".dark,\n[data-paleta].dark"));
    }

    $variables = array_merge($variables, variablesDePaleta('[data-paleta="d6"]'));

    if ($modo === 'oscuro') {
        $variables = array_merge($variables, variablesDePaleta('[data-paleta="d6"].dark'));
    }

    $resolver = function (string $valor) use (&$resolver, $variables): string {
        return preg_match('/var\(--cdi-([a-z-]+)\)/', $valor, $c) ? $resolver($variables[$c[1]]) : $valor;
    };

    return array_map($resolver, $variables);
}

/** Color de `$color` con opacidad `$alfa` sobre `$base` (como las clases /70 y /10 de Tailwind). */
function mezclarColores(string $color, string $base, float $alfa): string
{
    $mezcla = array_map(
        fn (string $c, string $b): string => sprintf('%02x', round($alfa * hexdec($c) + (1 - $alfa) * hexdec($b))),
        str_split(ltrim($color, '#'), 2),
        str_split(ltrim($base, '#'), 2),
    );

    return '#'.implode('', $mezcla);
}

test('el Diseño 6 usa los colores del manual en claro y oscuro', function () {
    expect(paletaCompleta('claro'))->toMatchArray(['primario' => '#292929', 'secundario' => '#88602f', 'seleccion' => '#3e3c3c', 'boton' => '#c08e59'])
        ->and(paletaCompleta('oscuro'))->toMatchArray(['primario' => '#ddb078', 'secundario' => '#b5b5b5', 'seleccion' => '#90a796', 'boton' => '#90a796']);
});

test('el dorado de detalle del modo claro no resta lectura', function () {
    $p = paletaCompleta('claro');

    expect($p['detalle'])->toBe('#ddb078')
        ->and(relacionDeContraste($p['texto'], $p['detalle']))->toBeGreaterThanOrEqual(4.5)
        ->and(relacionDeContraste($p['texto'], mezclarColores($p['detalle'], $p['superficie'], 0.45)))->toBeGreaterThanOrEqual(4.5)
        ->and(relacionDeContraste($p['numero-activo'], $p['seleccion']))->toBeGreaterThanOrEqual(4.5);
});

test('cumple contraste AA en los usos de la interfaz', function (string $modo) {
    $p = paletaCompleta($modo);

    $revisiones = [
        'botón principal' => [$p['sobre-boton'], $p['boton'], 4.5],
        'botón principal al pasar el cursor' => [$p['sobre-boton-hover'], $p['boton-hover'], 4.5],
        'selección del menú' => [$p['sobre-seleccion'], $p['seleccion'], 4.5],
        'selección sobre el menú (3:1)' => [$p['seleccion'], $p['superficie'], 3.0],
        'texto sobre superficie' => [$p['texto'], $p['superficie'], 4.5],
        'texto sobre fondo' => [$p['texto'], $p['fondo'], 4.5],
        'enlaces sobre superficie' => [$p['primario'], $p['superficie'], 4.5],
        'enlaces sobre fondo' => [$p['primario'], $p['fondo'], 4.5],
        'secundario sobre superficie' => [$p['secundario'], $p['superficie'], 4.5],
        'texto sobre encabezado de tabla' => [$p['texto'], mezclarColores($p['secundario'], $p['superficie'], 0.10), 4.5],
        'texto atenuado sobre superficie' => [mezclarColores($p['texto'], $p['superficie'], 0.70), $p['superficie'], 4.5],
        'texto atenuado sobre fondo' => [mezclarColores($p['texto'], $p['fondo'], 0.70), $p['fondo'], 4.5],
        'borde de controles (3:1)' => [mezclarColores($p['texto'], $p['superficie'], 0.60), $p['superficie'], 3.0],
        'cifras destacadas, texto grande (3:1)' => [$p['acento-texto'], $p['superficie'], 3.0],
    ];

    foreach (['exito', 'advertencia', 'error', 'informacion', 'neutral'] as $funcional) {
        $revisiones["{$funcional} sobre superficie"] = [$p[$funcional], $p['superficie'], 4.5];
    }

    foreach ($revisiones as $nombre => [$a, $b, $minimo]) {
        expect(relacionDeContraste($a, $b))->toBeGreaterThanOrEqual($minimo, "{$modo}: {$nombre}");
    }
})->with(['claro', 'oscuro']);

test('las vistas no usan colores funcionales fuera de los estados', function () {
    $permitidos = ['estado.blade.php', 'aviso.blade.php', 'boton.blade.php', 'campo.blade.php', 'estado-ppi.blade.php', 'welcome.blade.php', 'apariencia.blade.php', 'vista-previa.blade.php'];

    $usos = collect(File::allFiles(resource_path('views')))
        ->reject(fn (SplFileInfo $archivo): bool => in_array($archivo->getFilename(), $permitidos, true))
        ->filter(fn (SplFileInfo $archivo): bool => preg_match('/(?:text|border)-neutral/', File::get($archivo->getPathname())) === 1)
        ->map(fn (SplFileInfo $archivo): string => $archivo->getRelativePathname())
        ->values()
        ->all();

    expect($usos)->toBe([]);
});
