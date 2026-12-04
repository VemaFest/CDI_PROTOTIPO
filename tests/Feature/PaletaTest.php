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

    preg_match('/(?:^|
)'.preg_quote($selector, '/').'\s*\{([^}]*)\}/', $css, $bloque);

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
 * Variables de una de las cinco paletas en un modo, con los colores funcionales comunes.
 *
 * @return array<string, string>
 */
function paletaCompleta(string $clave, string $modo): array
{
    $oscuro = $modo === 'oscuro';
    $propios = $clave === 'd2'
        ? ($oscuro ? '.dark, [data-paleta="d2"].dark' : ':root, [data-paleta="d2"]')
        : "[data-paleta=\"{$clave}\"]".($oscuro ? '.dark' : '');

    return variablesDePaleta($propios) + variablesDePaleta($oscuro ? ".dark,\n[data-paleta].dark" : ":root,\n[data-paleta]");
}

dataset('paletas', fn (): array => collect(['d1', 'd2', 'd3', 'd4', 'd5'])
    ->crossJoin(['claro', 'oscuro'])
    ->mapWithKeys(fn (array $c): array => ["{$c[0]} {$c[1]}" => $c])
    ->all());

test('cada paleta define todas las variantes en claro y oscuro', function (string $clave, string $modo) {
    expect(paletaCompleta($clave, $modo))->toHaveKeys(['primario', 'secundario', 'acento', 'fondo', 'superficie', 'texto', 'borde', 'exito', 'advertencia', 'error', 'informacion', 'neutral']);
})->with('paletas');

test('las 5 paletas cumplen contraste AA en botón primario, texto y colores funcionales', function (string $clave, string $modo) {
    $p = paletaCompleta($clave, $modo);

    $pares = [['primario', 'superficie'], ['texto', 'fondo'], ['texto', 'superficie']];
    foreach (['exito', 'advertencia', 'error', 'informacion', 'neutral'] as $funcional) {
        $pares[] = [$funcional, 'superficie'];
    }

    foreach ($pares as [$a, $b]) {
        expect(relacionDeContraste($p[$a], $p[$b]))->toBeGreaterThanOrEqual(4.5, "{$clave} {$modo}: {$a} sobre {$b}");
    }
})->with('paletas');

test('incumplimientos de contraste conocidos del manual (pendientes de decidir con el equipo)', function () {
    $fallos = [];

    foreach (['d1', 'd2', 'd3', 'd4', 'd5'] as $clave) {
        foreach (['claro', 'oscuro'] as $modo) {
            $p = paletaCompleta($clave, $modo);
            $revisiones = ['secundario sobre superficie' => [$p['secundario'], $p['superficie'], 4.5], 'acento sobre superficie (3:1)' => [$p['acento'], $p['superficie'], 3.0]];
            foreach (['exito', 'advertencia', 'error', 'informacion', 'neutral'] as $funcional) {
                $revisiones["{$funcional} sobre fondo"] = [$p[$funcional], $p['fondo'], 4.5];
            }

            foreach ($revisiones as $nombre => [$a, $b, $minimo]) {
                if (relacionDeContraste($a, $b) < $minimo) {
                    $fallos[] = "{$clave} {$modo}: {$nombre}";
                }
            }
        }
    }

    expect($fallos)->toBe([
        'd1 claro: secundario sobre superficie',
        'd1 claro: acento sobre superficie (3:1)',
        'd1 claro: advertencia sobre fondo',
        'd3 claro: exito sobre fondo',
        'd3 claro: advertencia sobre fondo',
        'd4 claro: advertencia sobre fondo',
        'd5 claro: exito sobre fondo',
        'd5 claro: advertencia sobre fondo',
    ]);
});
