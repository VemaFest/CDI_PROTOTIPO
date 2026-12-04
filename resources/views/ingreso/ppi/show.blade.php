{{-- Proceso 03 · Historial del PPI de un candidato. --}}
<x-layouts.app :titulo="$expediente['solicitante']" grupo="Ingreso" proceso="03">
    <section aria-labelledby="titulo-estado" class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4 sm:p-6">
        <div class="flex flex-wrap items-center gap-3">
            <h2 id="titulo-estado" class="text-xl/7">PPI</h2>
            <x-estado-ppi :estado="$expediente['ppi']" />
        </div>

        @if ($expediente['ppi'] === 'sin_enviar')
            <form method="POST" action="{{ route('ppi.envio', $expediente['id']) }}" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                @csrf
                <p class="text-sm/5">Entrevista registrada el {{ $expediente['entrevista']['fecha'] }}. El PPI está listo para enviarse al facilitador.</p>
                <x-boton type="submit">Registrar envío al facilitador</x-boton>
            </form>
        @elseif ($expediente['ppi'] === 'enviado')
            <form method="POST" action="{{ route('ppi.respuesta', $expediente['id']) }}" class="flex flex-col gap-4">
                @csrf
                <div class="sm:max-w-sm">
                    <x-campo etiqueta="Respuesta de Compassion" nombre="resultado" obligatorio :opciones="['aprobado' => 'Aprobado', 'rechazado' => 'Rechazado']" />
                </div>
                <div class="flex flex-col gap-3 sm:flex-row-reverse sm:justify-end">
                    <x-boton type="submit">Registrar respuesta</x-boton>
                    <x-boton variante="secundario" :href="route('ppi.index')">Cancelar</x-boton>
                </div>
            </form>
        @elseif ($expediente['ppi'] === 'aprobado')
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
                    </tr>
                </thead>
                <tbody>
                    @forelse (array_reverse($expediente['historial_ppi']) as $movimiento)
                        <tr>
                            <td data-etiqueta="Fecha" class="tabular-nums">{{ $movimiento['fecha'] }}</td>
                            <td data-etiqueta="Movimiento">{{ $movimiento['evento'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="py-8 text-center text-texto/70 max-sm:justify-center">Sin movimientos.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <p><a href="{{ route('ppi.index') }}" class="accion">← Volver a PPI de candidatos</a></p>
</x-layouts.app>
