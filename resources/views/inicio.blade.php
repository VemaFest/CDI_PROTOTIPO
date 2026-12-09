{{-- Dashboard de inicio. Cifras de la convocatoria actual (procesos 01 a 04). --}}
@php
    $r = $resumen;
    // Singular o plural según la cifra.
    $pl = fn (int $n, string $singular, string $plural): string => $n === 1 ? $singular : $plural;

    $pendientes = [
        [$r['sin_completar'], $pl($r['sin_completar'], 'Expediente por completar', 'Expedientes por completar'), 'solicitudes.index'],
        [$r['sin_entrevista'], $pl($r['sin_entrevista'], 'Candidato sin entrevista', 'Candidatos sin entrevista'), 'entrevistas.index'],
        [$r['ppi_sin_enviar'], 'PPI por enviar', 'ppi.index'],
        [$r['ppi_esperando'], 'PPI esperando respuesta de Compassion', 'ppi.index'],
        [$r['por_matricular'], $pl($r['por_matricular'], 'Seleccionado por matricular', 'Seleccionados por matricular'), 'matricula.index'],
    ];
    $indicadores = [
        [$pl($r['solicitudes'], 'Solicitud recibida', 'Solicitudes recibidas'), $r['solicitudes'], null, 'solicitudes.index'],
        [$pl($r['seleccionados'], 'Seleccionado', 'Seleccionados'), $r['seleccionados'], "de {$cupo}", 'solicitudes.index'],
        [$pl($r['matriculados'], 'Matriculado', 'Matriculados'), $r['matriculados'], null, 'matricula.index'],
        [$pl($r['por_matricular'], 'Pendiente de matrícula', 'Pendientes de matrícula'), $r['por_matricular'], $pl($r['por_matricular'], 'seleccionado sin matrícula', 'seleccionados sin matrícula'), 'matricula.index'],
    ];
    $embudo = [
        [$pl($r['solicitudes'], 'Solicitud', 'Solicitudes'), $r['solicitudes'], 'bg-primario'],
        [$pl($r['seleccionados'], 'Seleccionado', 'Seleccionados'), $r['seleccionados'], 'bg-secundario'],
        [$pl($r['entrevistados'], 'Entrevistado', 'Entrevistados'), $r['entrevistados'], 'bg-acento'],
        ['PPI aprobado', $r['ppi_aprobados'], 'bg-primario'],
        [$pl($r['matriculados'], 'Matriculado', 'Matriculados'), $r['matriculados'], 'bg-secundario'],
    ];
    $respuestas = [
        [$pl($r['ppi_aprobados'], 'Aprobada', 'Aprobadas'), $r['ppi_aprobados'], 'bg-exito'],
        [$pl($r['ppi_rechazados'], 'Rechazada', 'Rechazadas'), $r['ppi_rechazados'], 'bg-error'],
        [$pl($r['ppi_esperando'], 'Pendiente de respuesta', 'Pendientes de respuesta'), $r['ppi_esperando'], 'bg-advertencia'],
    ];
    $disponibles = max(0, $cupo - $r['seleccionados']);
    $cupos = [
        [$pl($r['seleccionados'], 'Seleccionado', 'Seleccionados'), $r['seleccionados'], 'bg-primario'],
        [$pl($disponibles, 'Disponible', 'Disponibles'), $disponibles, 'bg-acento'],
    ];
@endphp
<x-layouts.app titulo="Inicio" proceso="inicio">
    <section aria-labelledby="titulo-pendientes" class="flex flex-col gap-4">
        <h2 id="titulo-pendientes" class="text-xl/7">Qué sigue hoy</h2>

        <ul class="flex flex-col overflow-hidden rounded-lg border border-borde bg-superficie">
            @foreach ($pendientes as [$cantidad, $texto, $ruta])
                <li class="border-t border-borde first:border-t-0">
                    <a href="{{ route($ruta) }}" class="flex min-h-14 items-center gap-4 px-4 py-2 hover:bg-secundario/5 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-primario">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-full font-titulos text-2xl/8 font-bold text-acento-texto tabular-nums not-dark:bg-detalle not-dark:text-texto">{{ $cantidad }}</span>
                        <span class="min-w-0 flex-1 text-base/6 font-medium">{{ $texto }}</span>
                        @if ($cantidad > 0)
                            <span class="shrink-0 text-sm/5 font-medium text-primario">Ver <span aria-hidden="true">→</span></span>
                        @else
                            <x-estado tipo="exito">Al día</x-estado>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

    <section aria-labelledby="titulo-indicadores" class="flex flex-col gap-4">
        <div class="flex flex-col gap-1">
            <h2 id="titulo-indicadores" class="text-xl/7">Ingreso del período</h2>
            <p class="text-sm/5 text-texto/70">Cifras de la convocatoria actual (procesos 01 a 04). Cupo del período: {{ $cupo }} participantes.</p>
        </div>

        <dl class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ($indicadores as [$etiqueta, $valor, $nota, $ruta])
                <a href="{{ route($ruta) }}" class="flex flex-col gap-1 rounded-lg border border-borde bg-superficie p-4 not-dark:border-2 not-dark:border-detalle hover:border-acento focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primario">
                    <dt class="text-sm/5 text-texto/70">{{ $etiqueta }}</dt>
                    <dd class="font-titulos text-4xl/[44px] font-bold text-acento-texto tabular-nums">
                        {{ $valor }}@if ($nota)<span class="block text-sm/5 font-normal text-texto/70">{{ $nota }}</span>@endif
                    </dd>
                </a>
            @endforeach
        </dl>
    </section>

    <section aria-labelledby="titulo-graficos" class="flex flex-col gap-4">
        <h2 id="titulo-graficos" class="text-xl/7">Gráficos</h2>

        <div class="grid gap-6 lg:grid-cols-2">
            <article class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4">
                <div class="flex flex-col gap-1">
                    <h3 class="text-lg/[26px] font-medium">Embudo del ingreso</h3>
                    <p class="text-sm/5 text-texto/70">Cuántos expedientes llegan a cada etapa (procesos 01 a 04).</p>
                </div>
                <x-barras :filas="$embudo" :maximo="$r['solicitudes']" />
            </article>

            <article class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4">
                <div class="flex flex-col gap-1">
                    <h3 class="text-lg/[26px] font-medium">Respuestas de Compassion</h3>
                    <p class="text-sm/5 text-texto/70">PPI enviados al facilitador, según su respuesta (proceso 03).</p>
                </div>
                <x-barras :filas="$respuestas" :maximo="$r['ppi_aprobados'] + $r['ppi_rechazados'] + $r['ppi_esperando']" />
            </article>

            <article class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4">
                <div class="flex flex-col gap-1">
                    <h3 class="text-lg/[26px] font-medium">Cupos del período</h3>
                    <p class="text-sm/5 text-texto/70">Seleccionados frente a cupos disponibles, de {{ $cupo }} (proceso 01).</p>
                </div>
                <x-barras :filas="$cupos" :maximo="$cupo" />
            </article>
        </div>
    </section>
</x-layouts.app>
