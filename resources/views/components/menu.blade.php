@props(['activo' => null])

@php
    ['grupos' => $grupos, 'rutas' => $rutas] = config('procesos');
@endphp

<nav aria-label="Procesos" {{ $attributes->merge(['class' => 'flex flex-col gap-6']) }}>
    @foreach ($grupos as $grupo => $procesos)
        <div class="flex flex-col gap-1">
            <p class="px-4 text-xs/[18px] font-medium tracking-wide text-neutral uppercase">{{ $grupo }}</p>

            <ul class="flex flex-col">
                @foreach ($procesos as $numero => $nombre)
                    @php($esActivo = (string) $numero === $activo)
                    <li>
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

    <ul>
        @foreach (['inicio' => ['Inicio', 'inicio'], 'apariencia' => ['Apariencia', 'apariencia']] as $clave => [$texto, $ruta])
            <li>
                <a
                    href="{{ route($ruta) }}"
                    @if ($activo === $clave) aria-current="page" @endif
                    @class([
                        'flex min-h-11 items-center gap-3 border-l-[3px] px-4 py-2 text-sm/5 font-medium hover:bg-fondo focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-primario lg:min-h-10',
                        'border-primario text-primario' => $activo === $clave,
                        'border-transparent text-texto' => $activo !== $clave,
                    ])
                >
                    <span>{{ $texto }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</nav>
