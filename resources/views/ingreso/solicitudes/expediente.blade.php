{{-- Proceso 01 · Completar los datos que la recepción dejó en blanco. --}}
<x-layouts.app titulo="Completar expediente" grupo="Ingreso" proceso="01">
    <form method="POST" action="{{ route('solicitudes.expediente', $solicitud) }}" class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4 sm:p-6">
        @csrf
        @method('PATCH')

        <fieldset>
            <legend class="mb-4 font-titulos text-xl/7 font-semibold">{{ $solicitud->candidato->nombre_completo }}</legend>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-campo etiqueta="Fecha de nacimiento" nombre="fecha_nacimiento" tipo="date" obligatorio :value="$solicitud->candidato->fecha_nacimiento?->format('Y-m-d')" :max="today()->subDay()->toDateString()" />
                <x-campo etiqueta="Sexo" nombre="id_sexo" obligatorio :opciones="$sexos" :value="$solicitud->candidato->id_sexo" />
                <x-campo etiqueta="Tiempo de traslado (minutos)" nombre="minutos_traslado" tipo="number" min="0" max="600" obligatorio :value="$solicitud->minutos_traslado" />
                <x-campo etiqueta="Valoración de necesidad espiritual" nombre="valoracion_espiritual" tipo="number" min="1" max="10" obligatorio :value="$solicitud->valoracion_espiritual" ayuda="Escala de 1 a 10." />
            </div>
        </fieldset>

        <div class="flex flex-col gap-3 sm:flex-row-reverse">
            <x-boton type="submit">Guardar expediente</x-boton>
            <x-boton variante="secundario" :href="route('solicitudes.index')">Cancelar</x-boton>
        </div>
    </form>
</x-layouts.app>
