<?php

use Illuminate\Support\Facades\File;

/**
 * Devuelve las variables --cdi-* declaradas dentro del bloque CSS indicado.
 *
 * @return array<string, string>
 */
function variablesDePaleta(string $selector): array
{
    $css = str_replace("\r\n", "\n", File::get(resource_path('css/paleta.css')));

    preg_match('/(?:^|\n)'.preg_quote($selector, '/').'\s*\{([^}]*)\}/', $css, $bloque);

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

/** Token de paleta al que apunta un token derivado (sobre-secundario, acento-texto) en una paleta y modo. */
function tokenDerivado(string $nombre, string $clave, string $modo): string
{
    $css = str_replace("\r\n", "\n", File::get(resource_path('css/paleta.css')));
    $excepcion = '/\[data-paleta="'.$clave.'"\]:not\(\.dark\)\s*\{[^}]*--cdi-'.$nombre.':\s*var\(--cdi-([a-z]+)\)/';
    $porDefecto = '/:root,\s*\[data-paleta\]\s*\{[^}]*--cdi-'.$nombre.':\s*var\(--cdi-([a-z]+)\)/';

    if ($modo === 'claro' && preg_match($excepcion, $css, $coincidencia)) {
        return $coincidencia[1];
    }

    preg_match($porDefecto, $css, $coincidencia);

    return $coincidencia[1];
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

test('regla 60-30-10: menú, encabezados de tabla, texto atenuado, bordes y cifras cumplen contraste', function (string $clave, string $modo) {
    $p = paletaCompleta($clave, $modo);
    $sobreSecundario = $p[tokenDerivado('sobre-secundario', $clave, $modo)];
    $acentoTexto = $p[tokenDerivado('acento-texto', $clave, $modo)];

    $revisiones = [
        'texto del menú sobre secundario' => [$sobreSecundario, $p['secundario'], 4.5],
        'elemento activo: primario sobre superficie' => [$p['primario'], $p['superficie'], 4.5],
        'elemento activo: superficie sobre secundario (3:1)' => [$p['superficie'], $p['secundario'], 3.0],
        'texto sobre encabezado de tabla (tinte de secundario)' => [$p['texto'], mezclarColores($p['secundario'], $p['superficie'], 0.10), 4.5],
        'texto atenuado sobre superficie' => [mezclarColores($p['texto'], $p['superficie'], 0.70), $p['superficie'], 4.5],
        'texto atenuado sobre fondo' => [mezclarColores($p['texto'], $p['fondo'], 0.70), $p['fondo'], 4.5],
        'borde de controles sobre superficie (3:1)' => [mezclarColores($p['texto'], $p['superficie'], 0.60), $p['superficie'], 3.0],
        'cifras destacadas, texto grande (3:1)' => [$acentoTexto, $p['superficie'], 3.0],
    ];

    foreach ($revisiones as $nombre => [$a, $b, $minimo]) {
        expect(relacionDeContraste($a, $b))->toBeGreaterThanOrEqual($minimo, "{$clave} {$modo}: {$nombre}");
    }
})->with('paletas');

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
