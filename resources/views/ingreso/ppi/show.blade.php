{{-- Proceso 03 · PPI de un candidato: tablas envio_ppi y respuesta_compassion. --}}
@php
    $estado = $solicitud->estadoPpi();
    $envio = $solicitud->ultimoEnvio();
    $respuesta = $envio?->respuestaCompassion;
@endphp
<x-layouts.app :titulo="$solicitud->candidato->nombre_completo" grupo="Ingreso" proceso="03">
    <section aria-labelledby="titulo-estado" class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4 sm:p-6">
        <div class="flex flex-wrap items-center gap-3">
            <h2 id="titulo-estado" class="text-xl/7">PPI</h2>
            <x-estado-ppi :estado="$estado" />
        </div>

        @if ($estado === 'sin_enviar')
            <p class="text-sm/5">Entrevista registrada el {{ $solicitud->entrevista->fecha_entrevista->format('d/m/Y') }}. El PPI está listo para enviarse al facilitador.</p>
            <form method="POST" action="{{ route('ppi.envio', $solicitud) }}" class="flex flex-col gap-4">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-campo etiqueta="Correo del facilitador" nombre="destinatario" tipo="email" maxlength="200" obligatorio />
                    <x-campo etiqueta="Fecha de envío" nombre="fecha_envio" tipo="date" :value="today()->toDateString()" :max="today()->toDateString()" obligatorio />
                    <div class="sm:col-span-2">
                        <x-campo etiqueta="Observaciones del envío" nombre="observaciones" tipo="textarea" maxlength="500" />
                    </div>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row-reverse sm:justify-end">
                    <x-boton type="submit">Registrar envío al facilitador</x-boton>
                    <x-boton variante="secundario" :href="route('ppi.index')">Cancelar</x-boton>
                </div>
            </form>
        @elseif ($estado === 'enviado')
            <form method="POST" action="{{ route('ppi.respuesta', $solicitud) }}" class="flex flex-col gap-4">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-campo etiqueta="Respuesta de Compassion" nombre="id_estado_respuesta_compassion" obligatorio :opciones="$resultados" />
                    <x-campo etiqueta="Fecha de la respuesta" nombre="fecha_respuesta" tipo="date" :value="today()->toDateString()" :max="today()->toDateString()" obligatorio />
                    <x-campo etiqueta="Porcentaje PPI" nombre="porcentaje_ppi" tipo="number" min="0" max="100" step="0.01" ayuda="De 0 a 100." />
                    <div class="sm:col-span-2">
                        <x-campo etiqueta="Observaciones de la respuesta" nombre="observaciones" tipo="textarea" maxlength="500" />
                    </div>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row-reverse sm:justify-end">
                    <x-boton type="submit">Registrar respuesta</x-boton>
                    <x-boton variante="secundario" :href="route('ppi.index')">Cancelar</x-boton>
                </div>
            </form>
        @elseif ($estado === 'aprobado')
            <x-aviso tipo="exito">Compassion aprobó el PPI. El candidato puede continuar a la <a href="{{ route('matricula.index') }}" class="font-medium text-primario underline underline-offset-4">matrícula</a>.</x-aviso>
        @else
            <x-aviso tipo="advertencia">Compassion rechazó el PPI. La resolución no habilita la matrícula.</x-aviso>
        @endif
    </section>

    <section aria-labelledby="titulo-historial" class="flex flex-col gap-4">
        <h2 id="titulo-historial">Historial del PPI</h2>

        <div class="overflow-hidden rounded-lg border border-borde bg-superficie">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col">Fecha</th>
                        <th scope="col">Movimiento</th>
                        <th scope="col">Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($respuesta?->fecha_respuesta)
                        <tr>
                            <td data-etiqueta="Fecha" class="tabular-nums">{{ $respuesta->fecha_respuesta->format('d/m/Y') }}</td>
                            <td data-etiqueta="Movimiento">Respuesta de Compassion: {{ mb_strtolower($respuesta->estadoRespuestaCompassion->nombre) }}.@if ($respuesta->porcentaje_ppi !== null) PPI {{ $respuesta->porcentaje_ppi }} %.@endif</td>
                            <td data-etiqueta="Observaciones">{{ $respuesta->observaciones ?: '—' }}</td>
                        </tr>
                    @endif
                    @if ($envio)
                        <tr>
                            <td data-etiqueta="Fecha" class="tabular-nums">{{ $envio->fecha_envio?->format('d/m/Y') ?? '—' }}</td>
                            <td data-etiqueta="Movimiento">PPI enviado a {{ $envio->destinatario }}.</td>
                            <td data-etiqueta="Observaciones">{{ $envio->observaciones ?: '—' }}</td>
                        </tr>
                    @else
                        <tr>
                            <td colspan="3" class="py-8 text-center text-texto/70 max-sm:justify-center">Sin movimientos.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </section>

    <p><a href="{{ route('ppi.index') }}" class="accion">← Volver a PPI de candidatos</a></p>
</x-layouts.app>
