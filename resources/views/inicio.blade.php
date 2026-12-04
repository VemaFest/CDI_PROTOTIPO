{{-- Dashboard de inicio. Cifras calculadas de los datos de ejemplo de Ingreso (procesos 01 a 04). --}}
@php
    $indicadores = [
        ['Solicitudes recibidas', $resumen['solicitudes'], null, 'solicitudes.index'],
        ['Seleccionados', $resumen['seleccionados'], "de {$cupo}", 'solicitudes.index'],
        ['Matriculados', $resumen['matriculados'], null, 'matricula.index'],
        ['Pendientes de matrícula', $resumen['por_matricular'], 'seleccionados sin matrícula', 'matricula.index'],
    ];
    $pendientes = [
        ['01', 'Expedientes por completar', $resumen['sin_completar'], 'solicitudes.index'],
        ['02', 'Candidatos sin entrevista', $resumen['sin_entrevista'], 'entrevistas.index'],
        ['03', 'PPI por enviar', $resumen['ppi_sin_enviar'], 'ppi.index'],
        ['03', 'PPI esperando respuesta de Compassion', $resumen['ppi_esperando'], 'ppi.index'],
        ['04', 'Seleccionados por matricular', $resumen['por_matricular'], 'matricula.index'],
    ];
    $r = $resumen;
    $embudo = [
        ['Solicitudes', $r['solicitudes'], 'bg-primario'],
        ['Seleccionados', $r['seleccionados'], 'bg-secundario'],
        ['Entrevistados', $r['entrevistados'], 'bg-acento'],
        ['PPI aprobado', $r['ppi_aprobados'], 'bg-primario'],
        ['Matriculados', $r['matriculados'], 'bg-secundario'],
    ];
    $respuestas = [
        ['Aprobadas', $r['ppi_aprobados'], 'bg-exito'],
        ['Rechazadas', $r['ppi_rechazados'], 'bg-error'],
        ['Pendientes de respuesta', $r['ppi_esperando'], 'bg-advertencia'],
    ];
    $cupos = [
        ['Seleccionados', $r['seleccionados'], 'bg-primario'],
        ['Disponibles', max(0, $cupo - $r['seleccionados']), 'bg-acento'],
    ];
    // Clases literales: Tailwind no detecta nombres armados con variables.
    $tokens = [
        'primario' => ['Primario', 'bg-primario'], 'secundario' => ['Secundario', 'bg-secundario'], 'acento' => ['Acento', 'bg-acento'],
        'fondo' => ['Fondo general', 'bg-fondo'], 'superficie' => ['Superficie', 'bg-superficie'], 'texto' => ['Texto', 'bg-texto'],
        'borde' => ['Bordes', 'bg-borde'], 'exito' => ['Éxito', 'bg-exito'], 'advertencia' => ['Advertencia', 'bg-advertencia'],
        'error' => ['Error', 'bg-error'], 'informacion' => ['Información', 'bg-informacion'], 'neutral' => ['Neutral', 'bg-neutral'],
    ];
    $muestra = collect($tokens)->map(fn ($t, $token) => [$t[0], '', $t[1], 100, $token])->values()->all();
    ['grupos' => $grupos, 'rutas' => $rutas] = config('procesos');
@endphp
<x-layouts.app titulo="Inicio" proceso="inicio">
    <section aria-labelledby="titulo-indicadores" class="flex flex-col gap-4">
        <div class="flex flex-col gap-1">
            <h2 id="titulo-indicadores">Ingreso del período</h2>
            <p class="text-sm/5 text-neutral">Cifras calculadas de los datos de ejemplo de los procesos 01 a 04. Cupo del período: {{ $cupo }} participantes.</p>
        </div>

        <dl class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ($indicadores as [$etiqueta, $valor, $nota, $ruta])
                <a href="{{ route($ruta) }}" class="flex flex-col gap-1 rounded-lg border border-borde bg-superficie p-4 hover:border-primario focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primario">
                    <dt class="text-sm/5 text-neutral">{{ $etiqueta }}</dt>
                    <dd class="font-titulos text-4xl/[44px] font-bold tabular-nums">
                        {{ $valor }}@if ($nota)<span class="block text-sm/5 font-normal text-neutral">{{ $nota }}</span>@endif
                    </dd>
                </a>
            @endforeach
        </dl>
    </section>

    <section aria-labelledby="titulo-graficos" class="flex flex-col gap-4">
        <h2 id="titulo-graficos">Gráficos</h2>

        <div class="grid gap-6 lg:grid-cols-2">
            <article class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4">
                <div class="flex flex-col gap-1">
                    <h3>Embudo del ingreso</h3>
                    <p class="text-sm/5 text-neutral">Cuántos expedientes llegan a cada etapa (procesos 01 a 04).</p>
                </div>
                <x-barras :filas="$embudo" :maximo="$r['solicitudes']" />
            </article>

            <article class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4">
                <div class="flex flex-col gap-1">
                    <h3>Respuestas de Compassion</h3>
                    <p class="text-sm/5 text-neutral">PPI enviados al facilitador, según su respuesta (proceso 03).</p>
                </div>
                <x-barras :filas="$respuestas" :maximo="$r['ppi_aprobados'] + $r['ppi_rechazados'] + $r['ppi_esperando']" />
            </article>

            <article class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4">
                <div class="flex flex-col gap-1">
                    <h3>Cupos del período</h3>
                    <p class="text-sm/5 text-neutral">Seleccionados frente a cupos disponibles, de {{ $cupo }} (proceso 01).</p>
                </div>
                <x-barras :filas="$cupos" :maximo="$cupo" />
            </article>
        </div>
    </section>

    <section aria-labelledby="titulo-pendientes" class="flex flex-col gap-4">
        <h2 id="titulo-pendientes">Pendientes por proceso</h2>

        <ul class="flex flex-col overflow-hidden rounded-lg border border-borde bg-superficie">
            @foreach ($pendientes as [$numero, $texto, $cantidad, $ruta])
                <li class="border-t border-borde first:border-t-0">
                    <a href="{{ route($ruta) }}" class="flex min-h-11 items-center gap-3 px-4 py-2 hover:bg-fondo focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-primario">
                        <span class="w-5 shrink-0 text-xs tabular-nums text-neutral">{{ $numero }}</span>
                        <span class="min-w-0 flex-1 text-sm/5 font-medium">{{ $texto }}</span>
                        <x-estado :tipo="$cantidad > 0 ? 'advertencia' : 'exito'">{{ $cantidad > 0 ? $cantidad.' pendientes' : 'Al día' }}</x-estado>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

    <section aria-labelledby="titulo-accesos" class="flex flex-col gap-4">
        <h2 id="titulo-accesos">Accesos directos a los procesos</h2>

        <div class="grid gap-6 md:grid-cols-2">
            @foreach ($grupos as $grupo => $procesos)
                <div class="flex flex-col gap-2 rounded-lg border border-borde bg-superficie p-4">
                    <h3>{{ $grupo }}</h3>
                    <ul class="flex flex-col">
                        @foreach ($procesos as $numero => $nombre)
                            <li>
                                <a href="{{ route($rutas[$numero]) }}" class="flex min-h-11 items-center gap-3 rounded-md px-2 py-2 text-sm/5 font-medium hover:bg-fondo focus-visible:outline-2 focus-visible:outline-primario">
                                    <span class="w-5 shrink-0 text-xs tabular-nums text-neutral">{{ $numero }}</span>
                                    <span>{{ $nombre }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </section>
</x-layouts.app>
