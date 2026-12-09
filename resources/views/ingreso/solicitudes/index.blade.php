{{-- Proceso 01 · Recepción de solicitudes. --}}
@php($abierta = $convocatoria?->estadoConvocatoria->codigo === 'ABIERTA')
<x-layouts.app titulo="Recepción de solicitudes" grupo="Ingreso" proceso="01">
    @if (! $convocatoria)
        <x-aviso tipo="advertencia">No hay una convocatoria registrada para el período actual.</x-aviso>
    @else
        <section aria-labelledby="titulo-convocatoria" class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4 sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div class="flex flex-col gap-2">
                <h2 id="titulo-convocatoria" class="text-xl/7">Convocatoria de matrícula</h2>
                <div class="flex flex-wrap items-center gap-3 text-sm/5">
                    @if ($abierta)
                        <x-estado tipo="exito">Abierta</x-estado>
                    @else
                        <x-estado tipo="neutral">{{ $convocatoria->estadoConvocatoria->nombre }}</x-estado>
                    @endif
                    <span>Seleccionados: <strong class="tabular-nums">{{ $seleccionados }} de {{ $convocatoria->cupo_ingreso }}</strong> (cupo del período)</span>
                </div>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <form method="POST" action="{{ route('solicitudes.convocatoria') }}">
                    @csrf
                    @method('PATCH')
                    <x-boton type="submit" variante="secundario" class="w-full">{{ $abierta ? 'Cerrar convocatoria' : 'Abrir convocatoria' }}</x-boton>
                </form>

                @if ($abierta)
                    <x-boton :href="route('solicitudes.create')">Registrar solicitud</x-boton>
                @endif
            </div>
        </section>
    @endif

    <section aria-labelledby="titulo-solicitudes" class="flex flex-col gap-4">
        <h2 id="titulo-solicitudes" class="text-xl/7">Solicitudes de ingreso</h2>

        <div class="overflow-hidden rounded-lg border border-borde bg-superficie">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col">Solicitante</th>
                        <th scope="col">Correlativo</th>
                        <th scope="col">Recepción</th>
                        <th scope="col" class="text-right">Traslado</th>
                        <th scope="col" class="text-right">Valoración</th>
                        <th scope="col">Etapa</th>
                        <th scope="col"><span class="sr-only">Acciones</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($solicitudes as $solicitud)
                        <tr>
                            <td class="font-medium max-sm:justify-start max-sm:text-left max-sm:text-base/6">{{ $solicitud->candidato->nombre_completo }}</td>
                            <td data-etiqueta="Correlativo" class="tabular-nums">{{ $solicitud->correlativo }}</td>
                            <td data-etiqueta="Recepción" class="tabular-nums">{{ $solicitud->fecha_recepcion->format('d/m/Y') }}</td>
                            <td data-etiqueta="Traslado" class="text-right tabular-nums">{{ $solicitud->minutos_traslado === null ? '—' : "{$solicitud->minutos_traslado} min" }}</td>
                            <td data-etiqueta="Valoración" class="text-right tabular-nums">{{ $solicitud->valoracion_espiritual ?? '—' }}</td>
                            <td data-etiqueta="Etapa">
                                @if (! $solicitud->expedienteCompleto())
                                    <x-estado tipo="advertencia">Expediente incompleto</x-estado>
                                @elseif ($solicitud->estaSeleccionada())
                                    <x-estado tipo="exito">Seleccionado</x-estado>
                                @else
                                    <x-estado tipo="neutral">En revisión</x-estado>
                                @endif
                            </td>
                            <td class="text-right max-sm:not-has-[a,form]:hidden max-sm:*:w-full">
                                @if (! $solicitud->expedienteCompleto())
                                    <x-boton variante="secundario" class="whitespace-nowrap" :href="route('solicitudes.expediente.edit', $solicitud)">
                                        Completar expediente<span class="sr-only"> de {{ $solicitud->candidato->nombre_completo }}</span>
                                    </x-boton>
                                @elseif (! $solicitud->estaSeleccionada())
                                    <form method="POST" action="{{ route('solicitudes.seleccion', $solicitud) }}">
                                        @csrf
                                        @method('PATCH')
                                        <x-boton type="submit" variante="secundario" class="max-sm:w-full">
                                            Confirmar selección<span class="sr-only"> de {{ $solicitud->candidato->nombre_completo }}</span>
                                        </x-boton>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-texto/70 max-sm:justify-center">No hay solicitudes en esta convocatoria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>
