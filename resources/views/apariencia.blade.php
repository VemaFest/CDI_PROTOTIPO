{{-- Elección y creación de apariencias. Las del manual salen de paleta.css (solo lectura); las propias se guardan en el navegador. --}}
@php
    $paletas = [
        'd2' => 'Diseño 2 · Dorado elegante',
        'd1' => 'Diseño 1 · Identidad institucional',
        'd3' => 'Diseño 3 · Café corporativo',
        'd4' => 'Diseño 4 · Minimalismo neutro',
        'd5' => 'Diseño 5 · Grafito y dorado',
    ];
    // Clases literales: Tailwind no detecta nombres armados con variables.
    $tokens = [
        'primario' => ['Primario', 'bg-primario'], 'secundario' => ['Secundario', 'bg-secundario'], 'acento' => ['Acento', 'bg-acento'],
        'fondo' => ['Fondo general', 'bg-fondo'], 'superficie' => ['Superficie', 'bg-superficie'], 'texto' => ['Texto', 'bg-texto'],
        'borde' => ['Bordes', 'bg-borde'], 'exito' => ['Éxito', 'bg-exito'], 'advertencia' => ['Advertencia', 'bg-advertencia'],
        'error' => ['Error', 'bg-error'], 'informacion' => ['Información', 'bg-informacion'], 'neutral' => ['Neutral', 'bg-neutral'],
    ];
    $muestra = collect($tokens)->map(fn ($t, $token) => [$t[0], '', $t[1], 100, $token])->values()->all();
@endphp
<x-layouts.app titulo="Apariencia" proceso="apariencia">
    <section aria-labelledby="titulo-muestra" class="flex flex-col gap-4">
        <div class="flex flex-col gap-1">
            <h2 id="titulo-muestra">Muestra de la paleta</h2>
            <p class="text-sm/5 text-texto/70">Colores por función de la apariencia en uso, con su HEX en el modo actual.</p>
        </div>

        <article class="rounded-lg border border-borde bg-superficie p-4">
            <x-barras :filas="$muestra" />
        </article>
    </section>

    <section data-apariencia aria-labelledby="titulo-paletas" class="flex flex-col gap-4">
        <div class="flex flex-col gap-1">
            <h2 id="titulo-paletas">Paletas del manual</h2>
            <p class="text-sm/5 text-texto/70">
                La elección se guarda solo en este navegador. El Diseño 2 es la paleta principal y es provisional.
                Las paletas del manual no se editan ni se eliminan; se pueden duplicar para crear una apariencia propia.
                El modo claro u oscuro se cambia con el botón de tema.
            </p>
        </div>

        <div>
            <x-boton variante="secundario" data-restablecer-paleta>Volver al Diseño 2</x-boton>
        </div>

        <p data-mensaje role="status" class="text-sm/5 font-medium text-exito empty:hidden"></p>

        <div class="flex flex-col gap-6">
            @foreach ($paletas as $clave => $nombre)
                <article data-tarjeta-paleta data-id="{{ $clave }}" class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h3>{{ $nombre }}</h3>
                        <div class="flex flex-wrap items-center gap-3">
                            <span data-en-uso hidden><x-estado tipo="exito">En uso</x-estado></span>
                            <x-boton data-accion="elegir" aria-pressed="false">Usar esta paleta</x-boton>
                            <x-boton variante="secundario" data-accion="duplicar">Duplicar para editar</x-boton>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-vista-previa data-paleta="{{ $clave }}" data-modo="claro" />
                        <x-vista-previa data-paleta="{{ $clave }}" data-modo="oscuro" :oscuro="true" />
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section aria-labelledby="titulo-propias" class="flex flex-col gap-4">
        <div class="flex flex-col gap-1">
            <h2 id="titulo-propias">Mis apariencias</h2>
            <p class="text-sm/5 text-texto/70">Apariencias propias, guardadas en este navegador. Solo se guardan las que cumplen contraste WCAG 2.2 AA.</p>
        </div>

        <div>
            <x-boton data-accion="nueva">Nueva apariencia</x-boton>
        </div>

        <p data-sin-propias class="text-sm/5 text-texto/70">Todavía no hay apariencias propias.</p>
        <div data-lista-propias class="flex flex-col gap-6"></div>
    </section>

    <section data-editor hidden aria-labelledby="titulo-editor" class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4 sm:p-6">
        <h2 id="titulo-editor" data-titulo-editor>Nueva apariencia</h2>

        <form data-formulario novalidate class="flex flex-col gap-6">
            <x-campo etiqueta="Nombre de la apariencia" nombre="nombre" obligatorio maxlength="40" />

            <div data-colores class="grid gap-6 md:grid-cols-2"></div>

            <div data-incumplimientos aria-live="polite"></div>

            <div class="grid gap-4 sm:grid-cols-2">
                <x-vista-previa data-vista="claro" />
                <x-vista-previa data-vista="oscuro" :oscuro="true" />
            </div>

            <div class="flex flex-wrap gap-3">
                <x-boton type="submit" data-guardar>Guardar apariencia</x-boton>
                <x-boton variante="secundario" data-accion="cancelar">Cancelar</x-boton>
            </div>
        </form>
    </section>

    {{-- Molde de la tarjeta de una apariencia propia; apariencia.js lo clona. --}}
    <template data-plantilla>
        <article data-tarjeta-paleta class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h3 data-nombre></h3>
                <div class="flex flex-wrap items-center gap-3">
                    <span data-en-uso hidden><x-estado tipo="exito">En uso</x-estado></span>
                    <x-boton data-accion="elegir" aria-pressed="false">Usar esta apariencia</x-boton>
                    <x-boton variante="secundario" data-accion="editar">Editar</x-boton>
                    <x-boton variante="secundario" data-accion="duplicar">Duplicar</x-boton>
                    <x-boton variante="peligro" data-accion="eliminar">Eliminar</x-boton>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <x-vista-previa data-modo="claro" />
                <x-vista-previa data-modo="oscuro" :oscuro="true" />
            </div>
        </article>
    </template>
</x-layouts.app>
