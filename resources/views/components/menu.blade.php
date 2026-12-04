@props(['activo' => null])

@php
    ['grupos' => $grupos, 'rutas' => $rutas] = config('procesos');

    // Sobre el fondo de secundario: texto sobre-secundario; el elemento activo es una pastilla de superficie con texto primario.
    $claseEnlace = 'mx-2 flex min-h-11 items-center gap-3 rounded-md px-3 py-2 text-sm/5 font-medium focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-sobre-secundario lg:min-h-10';
    $claseActivo = 'bg-superficie font-semibold text-primario focus-visible:outline-primario';
    $claseInactivo = 'text-sobre-secundario hover:bg-sobre-secundario/15';
@endphp

<nav aria-label="Procesos" {{ $attributes->merge(['class' => 'flex flex-col gap-2']) }}>
    <ul>
        <li>
            <a
                href="{{ route('inicio') }}"
                @if ($activo === 'inicio') aria-current="page" @endif
                @class([$claseEnlace, $claseActivo => $activo === 'inicio', $claseInactivo => $activo !== 'inicio'])
            >
                <span>Inicio</span>
            </a>
        </li>
    </ul>

    {{-- Solo el grupo del proceso activo llega desplegado; los demás se abren con un clic. --}}
    @foreach ($grupos as $grupo => $procesos)
        <details class="group border-t border-sobre-secundario/25" @if (array_key_exists((string) $activo, $procesos)) open @endif>
            <summary class="flex min-h-11 cursor-pointer list-none items-center justify-between gap-2 px-4 py-2 text-xs/[18px] font-semibold tracking-wide uppercase hover:bg-sobre-secundario/15 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-sobre-secundario lg:min-h-10 [&::-webkit-details-marker]:hidden">
                <span>{{ $grupo }}</span>
                <svg aria-hidden="true" class="size-4 shrink-0 transition-transform group-open:rotate-180 motion-reduce:transition-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                </svg>
            </summary>

            <ul class="flex flex-col pb-2">
                @foreach ($procesos as $numero => $nombre)
                    @php($esActivo = (string) $numero === $activo)
                    <li>
                        <a
                            href="{{ isset($rutas[$numero]) ? route($rutas[$numero]) : '#' }}"
                            @if ($esActivo) aria-current="page" @endif
                            @class([$claseEnlace, $claseActivo => $esActivo, $claseInactivo => ! $esActivo])
                        >
                            <span class="w-5 shrink-0 text-xs tabular-nums">{{ $numero }}</span>
                            <span>{{ $nombre }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </details>
    @endforeach

    <ul class="border-t border-sobre-secundario/25 pt-2">
        <li>
            <a
                href="{{ route('apariencia') }}"
                @if ($activo === 'apariencia') aria-current="page" @endif
                @class([$claseEnlace, $claseActivo => $activo === 'apariencia', $claseInactivo => $activo !== 'apariencia'])
            >
                <span>Apariencia</span>
            </a>
        </li>
    </ul>
</nav>
