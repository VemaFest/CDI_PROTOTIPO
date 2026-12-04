@props(['activo' => null])

@php
    /** Los 19 procesos de PRODUCT.md, agrupados por etapa del ciclo del participante. */
    $grupos = [
        'Ingreso' => [
            '01' => 'Recepción de solicitudes',
            '02' => 'Entrevista y ficha PPI',
            '03' => 'Envío del PPI y respuesta de Compassion',
            '04' => 'Matrícula',
        ],
        'Organización y actividades' => [
            '05' => 'Programas, grupos y secciones',
            '06' => 'Programación de actividades',
            '07' => 'Asistencia',
            '08' => 'Transporte',
        ],
        'Servicios y seguimiento' => [
            '09' => 'Actualización familiar',
            '10' => 'Cocina y merienda',
            '11' => 'Salud, bienestar y protección',
            '12' => 'Apoyo médico y reembolsos',
            '13' => 'Kits y otras ayudas',
            '14' => 'Patrocinio, cartas y regalos',
            '15' => 'Iglesia y comunidad',
            '16' => 'Seguimiento individual',
            '17' => 'Medición de resultados',
        ],
        'Cierre' => [
            '18' => 'Continuidad, baja o graduación',
            '19' => 'Cierre anual y rendición de cuentas',
        ],
    ];

    /** Procesos que ya tienen pantalla. */
    $rutas = [
        '01' => 'solicitudes.index',
        '02' => 'entrevistas.index',
        '03' => 'ppi.index',
        '04' => 'matricula.index',
        '05' => 'programas.index',
        '06' => 'actividades.index',
        '07' => 'asistencia.index',
        '08' => 'transporte.index',
        '09' => 'familia.index',
        '10' => 'cocina.index',
        '11' => 'salud.index',
        '12' => 'reembolsos.index',
        '13' => 'ayudas.index',
        '14' => 'patrocinio.index',
        '15' => 'iglesia.index',
        '16' => 'seguimiento.index',
        '17' => 'resultados.index',
    ];
@endphp

<nav aria-label="Procesos" {{ $attributes->merge(['class' => 'flex flex-col gap-6']) }}>
    @foreach ($grupos as $grupo => $procesos)
        <div class="flex flex-col gap-1">
            <p class="px-4 text-xs/[18px] font-medium tracking-wide text-neutral uppercase">{{ $grupo }}</p>

            <ul class="flex flex-col">
                @foreach ($procesos as $numero => $nombre)
                    @php($esActivo = $numero === $activo)
                    <li>
                        {{-- shortcut: los procesos sin pantalla se enlazan a "#" hasta crear sus rutas. --}}
                        <a
                            href="{{ isset($rutas[$numero]) ? route($rutas[$numero]) : '#' }}"
                            @if ($esActivo) aria-current="page" @endif
                            @class([
                                'flex min-h-11 items-center gap-3 border-l-[3px] px-4 py-2 text-sm/5 font-medium hover:bg-fondo focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-primario lg:min-h-10',
                                'border-primario text-primario' => $esActivo,
                                'border-transparent text-texto' => ! $esActivo,
                            ])
                        >
                            <span class="w-5 shrink-0 text-xs tabular-nums text-neutral">{{ $numero }}</span>
                            <span>{{ $nombre }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
</nav>
