{{-- Proceso 01 · Registrar solicitud de ingreso. --}}
<x-layouts.app titulo="Registrar solicitud" grupo="Ingreso" proceso="01">
    <form method="POST" action="{{ route('solicitudes.store') }}" class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4 sm:p-6">
        @csrf

        <fieldset class="flex flex-col gap-4">
            <legend class="mb-4 font-titulos text-xl/7 font-semibold">Solicitud de ingreso</legend>

            <div class="grid gap-4 sm:grid-cols-2">
                <x-campo etiqueta="Nombre del solicitante" nombre="solicitante" obligatorio autocomplete="off" />
                <x-campo etiqueta="Nombre del cuidador" nombre="cuidador" obligatorio autocomplete="off" />
                <x-campo etiqueta="Tiempo de traslado (minutos)" nombre="traslado_minutos" tipo="number" min="0" max="600" obligatorio />
                <x-campo
                    etiqueta="Valoración de necesidad espiritual"
                    nombre="necesidad_espiritual"
                    obligatorio
                    :opciones="array_combine(\App\Models\Ingreso::NECESIDADES_ESPIRITUALES, \App\Models\Ingreso::NECESIDADES_ESPIRITUALES)"
                />
            </div>
        </fieldset>

        <x-aviso>La solicitud se registra con el expediente incompleto. Complételo desde la lista antes de confirmar la selección.</x-aviso>

        <div class="flex flex-col gap-3 sm:flex-row-reverse">
            <x-boton type="submit">Registrar solicitud</x-boton>
            <x-boton variante="secundario" :href="route('solicitudes.index')">Cancelar</x-boton>
        </div>
    </form>
</x-layouts.app>
