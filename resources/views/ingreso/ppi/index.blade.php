{{-- Proceso 03 · Envío del PPI y respuesta de Compassion. --}}
<x-layouts.app titulo="Envío del PPI y respuesta de Compassion" grupo="Ingreso" proceso="03">
    <section aria-labelledby="titulo-ppi" class="flex flex-col gap-4">
        <div class="flex flex-col gap-1">
            <h2 id="titulo-ppi">PPI de candidatos entrevistados</h2>
            <p class="text-sm/5 text-texto/70">El PPI se envía al facilitador después de registrar la entrevista.</p>
        </div>

        <div class="overflow-hidden rounded-lg border border-borde bg-superficie">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col">Candidato</th>
                        <th scope="col">Entrevista</th>
                        <th scope="col">Estado del PPI</th>
                        <th scope="col">Último movimiento</th>
                        <th scope="col"><span class="sr-only">Acciones</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($solicitudes as $solicitud)
                        <tr>
                            <td data-etiqueta="Candidato" class="font-medium">{{ $solicitud->candidato->nombre_completo }}</td>
                            <td data-etiqueta="Entrevista" class="tabular-nums">{{ $solicitud->entrevista->fecha_entrevista->format('d/m/Y') }}</td>
                            <td data-etiqueta="Estado del PPI"><x-estado-ppi :estado="$solicitud->estadoPpi()" /></td>
                            <td data-etiqueta="Último movimiento" class="tabular-nums">{{ ($solicitud->ultimoEnvio()?->respuestaCompassion?->fecha_respuesta ?? $solicitud->ultimoEnvio()?->fecha_envio)?->format('d/m/Y') ?? '—' }}</td>
                            <td class="text-right">
                                <a href="{{ route('ppi.show', $solicitud) }}" class="accion">
                                    {{ match ($solicitud->estadoPpi()) { 'sin_enviar' => 'Registrar envío', 'enviado' => 'Registrar respuesta', default => 'Ver historial' } }}<span class="sr-only"> de {{ $solicitud->candidato->nombre_completo }}</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-texto/70 max-sm:justify-center">No hay candidatos entrevistados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>
