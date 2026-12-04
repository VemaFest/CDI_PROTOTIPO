<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        {{-- Aplica el tema antes de pintar para evitar el parpadeo. --}}
        <script>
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
        <header class="border-b border-borde bg-superficie">
            <div class="mx-auto flex max-w-5xl items-center justify-between gap-4 px-6 py-4">
                <div>
                    <p class="text-lg font-semibold text-primario">CDI Pan de Vida · H00702</p>
                    <p class="text-sm">Centro de Desarrollo Integral Pan de Vida</p>
                </div>

                <x-boton-tema />
            </div>
        </header>

        <main class="mx-auto flex max-w-5xl flex-col gap-8 px-6 py-10">
            <section class="flex flex-col gap-2">
                <h1 class="text-3xl font-bold">Sistema web de gestión institucional</h1>
                <p class="text-secundario">Formando vidas con principios y valores</p>
            </section>

            <section class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-6">
                <h2 class="text-xl font-semibold">Acciones</h2>

                <div class="flex flex-wrap gap-4">
                    <button
                        type="button"
                        class="rounded-md bg-primario px-4 py-2 text-sm font-semibold text-superficie focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-acento"
                    >
                        Acción principal
                    </button>

                    <button
                        type="button"
                        class="rounded-md border border-borde bg-superficie px-4 py-2 text-sm font-semibold text-texto hover:border-acento focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-acento"
                    >
                        Acción complementaria
                    </button>
                </div>
            </section>

            <section class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-6">
                <h2 class="text-xl font-semibold">Estados</h2>

                <ul class="flex flex-col gap-2 text-sm">
                    <li class="font-medium text-exito">✓ Éxito: la operación se completó.</li>
                    <li class="font-medium text-advertencia">! Advertencia: revise los datos antes de continuar.</li>
                    <li class="font-medium text-error">✕ Error: no se pudo guardar el registro.</li>
                    <li class="font-medium text-informacion">i Información: hay cambios pendientes de revisión.</li>
                    <li class="font-medium text-neutral">• Neutral: sin cambios.</li>
                </ul>
            </section>
        </main>

        <footer class="border-t border-borde py-6 text-center text-sm">
            <p class="italic">«Yo soy el pan de vida» · Juan 6:35</p>
        </footer>
    </body>
</html>
