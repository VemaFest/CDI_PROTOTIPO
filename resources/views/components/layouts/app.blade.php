@props(['titulo', 'grupo' => null, 'proceso' => null])

<!DOCTYPE html>
<html lang="es" data-paleta="d6">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $titulo }} · {{ config('app.name', 'CDI Pan de Vida') }}</title>

        {{-- Aplica el tema antes de pintar para evitar el parpadeo. --}}
        <script>
            // Apariencias propias (localStorage.paletasPropias): se vuelcan como variables --cdi-* por id.
            window.cdiEstilosPropios = () => {
                let lista = [];
                try { lista = JSON.parse(localStorage.paletasPropias || '[]'); } catch (e) {}
                const reglas = (modo) => Object.entries(modo || {})
                    .filter(([k, v]) => /^[a-z]+$/.test(k) && /^#[0-9a-f]{6}$/i.test(v))
                    .map(([k, v]) => `--cdi-${k}:${v}`).join(';');
                const estilo = document.getElementById('paleta-propia') || document.head.appendChild(Object.assign(document.createElement('style'), { id: 'paleta-propia' }));
                estilo.textContent = lista.filter((p) => /^p-\d+$/.test(p.id)).map((p) => {
                    const sel = `[data-paleta="${p.id}"][data-paleta="${p.id}"]`;
                    return `${sel}{${reglas(p.claro)}}${sel}.dark{${reglas(p.oscuro)}}`;
                }).join('');
            };
            window.cdiEstilosPropios();
            // Una elección guardada de las paletas anteriores (d1 a d5) vuelve al Diseño 6.
            document.documentElement.dataset.paleta = /^p-\d+$/.test(localStorage.paleta) ? localStorage.paleta : 'd6';
            document.documentElement.classList.toggle(
                'dark',
                localStorage.theme === 'dark' ||
                    (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches),
            );
        </script>

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-fondo font-sans text-texto antialiased">
        {{-- Barra superior en celular. --}}
        <header class="sticky top-0 z-20 flex h-14 items-center gap-2 border-b border-borde bg-superficie px-2 not-dark:border-b-4 not-dark:border-detalle lg:hidden">
            <button
                type="button"
                data-abrir-menu
                aria-controls="menu-principal"
                aria-expanded="false"
                class="inline-flex size-11 items-center justify-center rounded-md focus-visible:outline-2 focus-visible:outline-primario"
            >
                <svg aria-hidden="true" class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <span class="sr-only">Abrir menú</span>
            </button>

            <p class="min-w-0 flex-1 truncate font-titulos text-base/6 font-semibold">{{ $titulo }}</p>

            <x-boton-tema class="size-11 justify-center max-lg:px-0 focus-visible:outline-primario! [&_[data-texto-tema]]:sr-only" />
        </header>

        {{-- Fondo oscurecido del panel en celular. --}}
        <div data-cerrar-menu data-fondo-menu hidden class="fixed inset-0 z-30 bg-texto/40 lg:hidden"></div>

        <aside
            id="menu-principal"
            data-menu
            aria-label="Menú principal"
            class="fixed inset-y-0 left-0 z-40 flex w-72 flex-col overflow-y-auto border-r border-borde bg-superficie transition-[translate] duration-200 max-lg:invisible max-lg:-translate-x-full max-lg:data-abierto:visible max-lg:data-abierto:translate-x-0 motion-reduce:transition-none lg:w-64"
        >
            <div class="flex items-start justify-between gap-2 border-b border-borde p-4 not-dark:border-b-4 not-dark:border-detalle not-dark:bg-detalle/20">
                <a href="{{ url('/') }}" class="flex items-center gap-3 rounded-md focus-visible:outline-2 focus-visible:outline-primario">
                    {{-- El logotipo conserva su fondo blanco también en modo oscuro (manual de identidad). --}}
                    <img src="{{ asset('img/logo-cdi.png') }}" alt="" class="size-12 rounded-md border border-borde bg-white p-0.5">
                    <span class="flex flex-col">
                        <span class="font-titulos text-sm/5 font-semibold">CDI Pan de Vida</span>
                        <span class="text-xs/[18px]">HO0702</span>
                    </span>
                </a>

                <button
                    type="button"
                    data-cerrar-menu
                    class="inline-flex size-11 items-center justify-center rounded-md focus-visible:outline-2 focus-visible:outline-primario lg:hidden"
                >
                    <svg aria-hidden="true" class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                    <span class="sr-only">Cerrar menú</span>
                </button>
            </div>

            <x-menu :activo="$proceso" class="py-4" />
        </aside>

        <div class="lg:pl-64">
            <main class="mx-auto flex max-w-[1100px] flex-col gap-8 px-4 py-6 sm:px-6 lg:py-8">
                <header class="flex items-end justify-between gap-4 not-dark:border-b-2 not-dark:border-detalle not-dark:pb-4">
                    <div class="flex flex-col gap-1">
                        @if ($grupo && $proceso)
                            <p class="text-sm/5 text-texto/70">{{ $grupo }} › {{ $proceso }}</p>
                        @endif
                        <h1>{{ $titulo }}</h1>
                    </div>

                    <x-boton-tema class="max-lg:hidden" />
                </header>

                @session('exito')
                    <x-aviso tipo="exito">{{ $value }}</x-aviso>
                @endsession

                @session('error')
                    <x-aviso tipo="error">{{ $value }}</x-aviso>
                @endsession

                @session('aviso')
                    <x-aviso>{{ $value }}</x-aviso>
                @endsession

                {{ $slot }}
            </main>

            <footer class="flex flex-col items-center gap-4 border-t border-borde px-4 py-6 not-dark:border-t-4 not-dark:border-detalle text-center text-sm/5 text-texto/70">
                <p class="italic">«Yo soy el pan de vida» · Juan 6:35</p>
            </footer>
        </div>
    </body>
</html>
