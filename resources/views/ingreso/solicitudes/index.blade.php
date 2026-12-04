{{-- Proceso 01 · Recepción de solicitudes. Datos de ejemplo. --}}
<x-layouts.app titulo="Recepción de solicitudes" grupo="Ingreso" proceso="01">
    <section aria-labelledby="titulo-convocatoria" class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4 sm:flex-row sm:items-center sm:justify-between sm:p-6">
        <div class="flex flex-col gap-2">
            <h2 id="titulo-convocatoria" class="text-xl/7">Convocatoria de matrícula</h2>
            <div class="flex flex-wrap items-center gap-3 text-sm/5">
                @if ($datos['convocatoria_abierta'])
                    <x-estado tipo="exito">Abierta</x-estado>
                @else
                    <x-estado tipo="neutral">Cerrada</x-estado>
                @endif
                <span>Seleccionados: <strong class="tabular-nums">{{ $seleccionados }} de {{ \App\Models\Ingreso::CUPO }}</strong> (cupo del período)</span>
            </div>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <form method="POST" action="{{ route('solicitudes.convocatoria') }}">
                @csrf
                @method('PATCH')
                <x-boton type="submit" variante="secundario" class="w-full">
                    {{ $datos['convocatoria_abierta'] ? 'Cerrar convocatoria' : 'Abrir convocatoria' }}
                </x-boton>
            </form>

            @if ($datos['convocatoria_abierta'])
                <x-boton :href="route('solicitudes.create')">Registrar solicitud</x-boton>
            @endif
        </div>
    </section>

    @php
        // Primero lo que requiere acción: expediente incompleto, luego por seleccionar, al final los seleccionados.
        $expedientes = collect($datos['expedientes'])
            ->sortBy(fn ($s) => [! $s['expediente_completo'] ? 0 : ($s['seleccionado'] ? 2 : 1), $s['id']])
            ->values();
    @endphp

    <section aria-labelledby="titulo-solicitudes" class="flex flex-col gap-4">
        <h2 id="titulo-solicitudes" class="text-xl/7">Solicitudes de ingreso</h2>

        <div class="overflow-hidden rounded-lg border border-borde bg-superficie">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col">Solicitante</th>
                        <th scope="col">Fecha</th>
                        <th scope="col" class="text-right">Traslado</th>
                        <th scope="col">Necesidad espiritual</th>
                        <th scope="col">Etapa</th>
                        <th scope="col"><span class="sr-only">Acciones</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($expedientes as $solicitud)
                        <tr>
                            <td class="font-medium max-sm:justify-start max-sm:text-left max-sm:text-base/6">{{ $solicitud['solicitante'] }}</td>
                            <td data-etiqueta="Fecha" class="tabular-nums">{{ $solicitud['fecha_solicitud'] }}</td>
                            <td data-etiqueta="Traslado" class="text-right tabular-nums">{{ $solicitud['traslado_minutos'] }} min</td>
                            <td data-etiqueta="Necesidad espiritual">{{ $solicitud['necesidad_espiritual'] }}</td>
                            <td data-etiqueta="Etapa">
                                @if (! $solicitud['expediente_completo'])
                                    <x-estado tipo="advertencia">Expediente incompleto</x-estado>
                                @elseif ($solicitud['seleccionado'])
                                    <x-estado tipo="exito">Seleccionado</x-estado>
                                @else
                                    <x-estado tipo="neutral">En revisión</x-estado>
                                @endif
                            </td>
                            <td class="text-right max-sm:not-has-[form]:hidden max-sm:*:w-full">
                                @unless ($solicitud['expediente_completo'])
                                    <form method="POST" action="{{ route('solicitudes.expediente', $solicitud['id']) }}">
                                        @csrf
                                        @method('PATCH')
                                        <x-boton type="submit" variante="secundario" class="max-sm:w-full">
                                            Completar expediente<span class="sr-only"> de {{ $solicitud['solicitante'] }}</span>
                                        </x-boton>
                                    </form>
                                @elseif (! $solicitud['seleccionado'])
                                    <form method="POST" action="{{ route('solicitudes.seleccion', $solicitud['id']) }}">
                                        @csrf
                                        @method('PATCH')
                                        <x-boton type="submit" variante="secundario" class="max-sm:w-full">
                                            Confirmar selección<span class="sr-only"> de {{ $solicitud['solicitante'] }}</span>
                                        </x-boton>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-texto/70 max-sm:justify-center">No hay solicitudes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>
