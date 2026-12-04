{{-- Proceso 08 · Transporte. Datos de ejemplo. --}}
@php
    $tipos = ['pasado' => ['exito', 'Pasó'], 'en curso' => ['informacion', 'Bus en camino'], 'pendiente' => ['neutral', 'Pendiente']];
@endphp
<x-layouts.app titulo="Transporte" grupo="Organización y actividades" proceso="08">
    <section aria-labelledby="titulo-ruta" class="flex flex-col gap-4">
        <div class="flex flex-col gap-1">
            <h2 id="titulo-ruta">Recorrido de ida · Ruta de ejemplo 1</h2>
            <p class="text-sm/5 text-texto/70">Avance del bus por parada. Datos de ejemplo; los eventos no se guardan.</p>
        </div>

        <ol class="flex flex-col overflow-hidden rounded-lg border border-borde bg-superficie">
            @foreach ($paradas as $p)
                <li class="flex flex-wrap items-center gap-x-4 gap-y-1 border-t border-borde px-4 py-3 first:border-t-0">
                    <span class="w-6 text-sm/5 tabular-nums text-texto/70">{{ $p['orden'] }}</span>
                    <span class="min-w-0 flex-1 font-medium">{{ $p['parada'] }}</span>
                    <span class="text-sm/5 tabular-nums text-texto/70">{{ $p['hora'] }}</span>
                    <x-estado :tipo="$tipos[$p['estado']][0]">{{ $tipos[$p['estado']][1] }}</x-estado>
                </li>
            @endforeach
        </ol>
    </section>
</x-layouts.app>
