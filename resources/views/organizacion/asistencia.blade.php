{{-- Proceso 07 · Asistencia. Datos de ejemplo. --}}
@php
    $tipos = ['presente' => ['exito', 'Presente'], 'ausente' => ['error', 'Ausente'], 'justificado' => ['informacion', 'Justificado']];
    $totales = collect($registros)->countBy('estado');
@endphp
<x-layouts.app titulo="Asistencia" grupo="Organización y actividades" proceso="07">
    <section aria-labelledby="titulo-totales" class="flex flex-col gap-4">
        <h2 id="titulo-totales">Totales de la sesión</h2>

        <dl class="grid grid-cols-3 gap-3">
            @foreach ($tipos as $clave => [$tipo, $texto])
                <div class="flex flex-col gap-1 rounded-lg border border-borde bg-superficie p-4">
                    <dt class="text-sm/5 text-texto/70">{{ $texto }}</dt>
                    <dd class="font-titulos text-4xl/[44px] font-bold tabular-nums">{{ $totales[$clave] ?? 0 }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    <section aria-labelledby="titulo-lista" class="flex flex-col gap-4">
        <div class="flex flex-col gap-1">
            <h2 id="titulo-lista">Lista de la sesión · Grupo 1, 07/12/2026 08:00</h2>
            <p class="text-sm/5 text-texto/70">Datos de ejemplo; el registro no se guarda.</p>
        </div>

        <div class="overflow-hidden rounded-lg border border-borde bg-superficie">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col">Participante</th>
                        <th scope="col">Asistencia</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($registros as $r)
                        <tr>
                            <td data-etiqueta="Participante" class="font-medium">{{ $r['participante'] }}</td>
                            <td data-etiqueta="Asistencia"><x-estado :tipo="$tipos[$r['estado']][0]">{{ $tipos[$r['estado']][1] }}</x-estado></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>
