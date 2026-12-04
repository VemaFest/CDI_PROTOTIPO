{{-- Proceso 05 · Programas, grupos y secciones. Datos de ejemplo. --}}
<x-layouts.app titulo="Programas, grupos y secciones" grupo="Organización y actividades" proceso="05">
    <section aria-labelledby="titulo-secciones" class="flex flex-col gap-4">
        <div class="flex flex-col gap-1">
            <h2 id="titulo-secciones">Asignaciones por sección</h2>
            <p class="text-sm/5 text-texto/70">Cada participante se asigna a un programa, un grupo y una sección. Datos de ejemplo; no se guardan cambios.</p>
        </div>

        <div class="overflow-hidden rounded-lg border border-borde bg-superficie">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col">Programa</th>
                        <th scope="col">Grupo</th>
                        <th scope="col">Sección</th>
                        <th scope="col">Tutor</th>
                        <th scope="col">Participantes</th>
                        <th scope="col">Cupo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($secciones as $s)
                        <tr>
                            <td data-etiqueta="Programa" class="font-medium">{{ $s['programa'] }}</td>
                            <td data-etiqueta="Grupo">{{ $s['grupo'] }}</td>
                            <td data-etiqueta="Sección">{{ $s['seccion'] }}</td>
                            <td data-etiqueta="Tutor">{{ $s['tutor'] }}</td>
                            <td data-etiqueta="Participantes" class="tabular-nums">{{ $s['participantes'] }} de {{ $s['capacidad'] }}</td>
                            <td data-etiqueta="Cupo">
                                @if ($s['participantes'] >= $s['capacidad'])
                                    <x-estado tipo="advertencia">Completa · abrir sección adicional</x-estado>
                                @else
                                    <x-estado tipo="exito">{{ $s['capacidad'] - $s['participantes'] }} lugares libres</x-estado>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>
