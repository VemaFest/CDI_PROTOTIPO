{{-- Proceso 04 · Matrícula (CU-04.1). --}}
<x-layouts.app titulo="Matrícula" grupo="Ingreso" proceso="04">
    <section aria-labelledby="titulo-candidatos" class="flex flex-col gap-4">
        <div class="flex flex-col gap-1">
            <h2 id="titulo-candidatos">Candidatos seleccionados</h2>
            <p class="text-sm/5 text-texto/70">Solo se matricula a un candidato con resolución habilitante, expediente completo y sin matrícula activa.</p>
        </div>

        <div class="overflow-hidden rounded-lg border border-borde bg-superficie">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col">Candidato</th>
                        <th scope="col">Resolución (PPI)</th>
                        <th scope="col">Situación</th>
                        <th scope="col"><span class="sr-only">Acciones</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($solicitudes as $solicitud)
                        @php($impedimento = $solicitud->impedimentoDeMatricula())
                        <tr>
                            <td data-etiqueta="Candidato" class="font-medium">{{ $solicitud->candidato->nombre_completo }}</td>
                            <td data-etiqueta="Resolución (PPI)"><x-estado-ppi :estado="$solicitud->estadoPpi()" /></td>
                            <td data-etiqueta="Situación">
                                @if ($participantes->contains('id_participante', $solicitud->id_candidato))
                                    <x-estado tipo="exito">Matrícula activa</x-estado>
                                @elseif ($impedimento)
                                    <span class="text-texto/70">{{ $impedimento }}</span>
                                @else
                                    <x-estado tipo="informacion">Puede matricularse</x-estado>
                                @endif
                            </td>
                            <td class="text-right">
                                @unless ($impedimento)
                                    <a href="{{ route('matricula.create', $solicitud) }}" class="accion">
                                        Registrar matrícula<span class="sr-only"> de {{ $solicitud->candidato->nombre_completo }}</span>
                                    </a>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-texto/70 max-sm:justify-center">No hay candidatos seleccionados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section aria-labelledby="titulo-matriculas" class="flex flex-col gap-4">
        <h2 id="titulo-matriculas" class="text-xl/7">Matrículas registradas</h2>

        <div class="overflow-hidden rounded-lg border border-borde bg-superficie">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col">Participante</th>
                        <th scope="col" class="text-right">Correlativo</th>
                        <th scope="col">Fecha</th>
                        <th scope="col">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($participantes as $participante)
                        <tr>
                            <td data-etiqueta="Código" class="font-medium">{{ $participante->codigo_participante }}</td>
                            <td data-etiqueta="Participante">{{ $participante->persona->nombre_completo }}</td>
                            <td data-etiqueta="Correlativo" class="text-right tabular-nums">{{ $participante->correlativo_matricula }}</td>
                            <td data-etiqueta="Fecha" class="tabular-nums">{{ $participante->fecha_matricula->format('d/m/Y') }}</td>
                            <td data-etiqueta="Estado"><x-estado :tipo="$participante->estadoParticipante->codigo === 'ACTIVO' ? 'exito' : 'neutral'">{{ $participante->estadoParticipante->nombre }}</x-estado></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-texto/70 max-sm:justify-center">No hay matrículas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>
