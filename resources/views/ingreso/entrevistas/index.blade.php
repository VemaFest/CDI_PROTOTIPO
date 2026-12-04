{{-- Proceso 02 · Entrevista y ficha PPI. Datos de ejemplo. --}}
<x-layouts.app titulo="Entrevista y ficha PPI" grupo="Ingreso" proceso="02">
    <section aria-labelledby="titulo-entrevistas" class="flex flex-col gap-4">
        <div class="flex flex-col gap-1">
            <h2 id="titulo-entrevistas">Candidatos seleccionados</h2>
            <p class="text-sm/5 text-texto/70">Solo los candidatos seleccionados en la recepción de solicitudes pasan a entrevista.</p>
        </div>

        <div class="overflow-hidden rounded-lg border border-borde bg-superficie">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col">Candidato</th>
                        <th scope="col">Cuidador</th>
                        <th scope="col">Entrevista</th>
                        <th scope="col">Fecha</th>
                        <th scope="col"><span class="sr-only">Acciones</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($expedientes as $expediente)
                        <tr>
                            <td data-etiqueta="Candidato" class="font-medium">{{ $expediente['solicitante'] }}</td>
                            <td data-etiqueta="Cuidador">{{ $expediente['cuidador'] }}</td>
                            <td data-etiqueta="Entrevista">
                                @if ($expediente['entrevista'])
                                    <x-estado tipo="exito">Registrada</x-estado>
                                @else
                                    <x-estado tipo="advertencia">Pendiente</x-estado>
                                @endif
                            </td>
                            <td data-etiqueta="Fecha" class="tabular-nums">{{ $expediente['entrevista']['fecha'] ?? '—' }}</td>
                            <td class="text-right">
                                <a href="{{ route('entrevistas.show', $expediente['id']) }}" class="accion">
                                    {{ $expediente['entrevista'] ? 'Ver expediente' : 'Registrar entrevista' }}<span class="sr-only"> de {{ $expediente['solicitante'] }}</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-texto/70 max-sm:justify-center">No hay candidatos seleccionados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>
