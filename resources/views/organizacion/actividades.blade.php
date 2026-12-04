{{-- Proceso 06 · Programación de actividades. Datos de ejemplo. --}}
<x-layouts.app titulo="Programación de actividades" grupo="Organización y actividades" proceso="06">
    <section aria-labelledby="titulo-calendario" class="flex flex-col gap-4">
        <div class="flex flex-col gap-1">
            <h2 id="titulo-calendario">Calendario de sesiones</h2>
            <p class="text-sm/5 text-texto/70">Sesiones programadas por grupo según la malla curricular. Datos de ejemplo.</p>
        </div>

        <div class="overflow-hidden rounded-lg border border-borde bg-superficie">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col">Fecha</th>
                        <th scope="col">Hora</th>
                        <th scope="col">Actividad</th>
                        <th scope="col">Grupo</th>
                        <th scope="col">Responsable</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sesiones as $s)
                        <tr>
                            <td data-etiqueta="Fecha" class="tabular-nums">{{ $s['fecha'] }}</td>
                            <td data-etiqueta="Hora" class="tabular-nums">{{ $s['hora'] }}</td>
                            <td data-etiqueta="Actividad" class="font-medium">{{ $s['actividad'] }}</td>
                            <td data-etiqueta="Grupo">{{ $s['grupo'] }}</td>
                            <td data-etiqueta="Responsable">{{ $s['responsable'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>
