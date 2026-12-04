{{-- Proceso 02 · Expediente de entrevista de un candidato. --}}
<x-layouts.app :titulo="$expediente['solicitante']" grupo="Ingreso" proceso="02">
    <section aria-labelledby="titulo-solicitud" class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4 sm:p-6">
        <h2 id="titulo-solicitud" class="text-xl/7">Solicitud y datos del cuidador</h2>

        <dl class="datos">
            <div><dt>Candidato</dt><dd>{{ $expediente['solicitante'] }}</dd></div>
            <div><dt>Cuidador</dt><dd>{{ $expediente['cuidador'] }}</dd></div>
            <div><dt>Fecha de solicitud</dt><dd class="tabular-nums">{{ $expediente['fecha_solicitud'] }}</dd></div>
            <div><dt>Tiempo de traslado</dt><dd class="tabular-nums">{{ $expediente['traslado_minutos'] }} min</dd></div>
            <div><dt>Necesidad espiritual</dt><dd>{{ $expediente['necesidad_espiritual'] }}</dd></div>
        </dl>
    </section>

    @if ($expediente['entrevista'])
        <section aria-labelledby="titulo-entrevista" class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4 sm:p-6">
            <div class="flex flex-wrap items-center gap-3">
                <h2 id="titulo-entrevista" class="text-xl/7">Entrevista y ficha PPI</h2>
                <x-estado tipo="exito">Registrada</x-estado>
            </div>

            <dl class="datos">
                <div><dt>Fecha</dt><dd class="tabular-nums">{{ $expediente['entrevista']['fecha'] }}</dd></div>
                <div><dt>Entrevistador</dt><dd>{{ $expediente['entrevista']['entrevistador'] }}</dd></div>
                <div class="sm:col-span-2"><dt>Observaciones</dt><dd class="font-normal">{{ $expediente['entrevista']['observaciones'] ?: '—' }}</dd></div>
            </dl>
        </section>
    @else
        <form method="POST" action="{{ route('entrevistas.store', $expediente['id']) }}" class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4 sm:p-6">
            @csrf

            <fieldset class="flex flex-col gap-4">
                <legend class="mb-4 font-titulos text-xl/7 font-semibold">Registrar entrevista y ficha PPI</legend>

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-campo etiqueta="Fecha de la entrevista" nombre="fecha" tipo="date" :max="now()->toDateString()" obligatorio />
                    <x-campo etiqueta="Entrevistador" nombre="entrevistador" obligatorio ayuda="Capacitador curricular, tutor o director." />
                    <x-campo etiqueta="Observaciones" nombre="observaciones" />
                </div>
            </fieldset>

            <div class="flex flex-col gap-3 sm:flex-row-reverse">
                <x-boton type="submit">Registrar entrevista</x-boton>
                <x-boton variante="secundario" :href="route('entrevistas.index')">Cancelar</x-boton>
            </div>
        </form>
    @endif

    <p><a href="{{ route('entrevistas.index') }}" class="accion">← Volver a candidatos seleccionados</a></p>
</x-layouts.app>
