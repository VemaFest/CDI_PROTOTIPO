{{-- Proceso 01 · Registrar solicitud: tablas persona, vinculo_familiar, hogar y solicitud. --}}
<x-layouts.app titulo="Registrar solicitud" grupo="Ingreso" proceso="01">
    <form method="POST" action="{{ route('solicitudes.store') }}" class="flex flex-col gap-8 rounded-lg border border-borde bg-superficie p-4 sm:p-6">
        @csrf

        @if ($errors->any())
            <x-aviso tipo="error">No se registró la solicitud. Revise los campos marcados.</x-aviso>
        @endif

        <fieldset>
            <legend class="mb-4 font-titulos text-xl/7 font-semibold">Recepción</legend>
            <div class="grid gap-4 sm:grid-cols-3">
                <x-campo etiqueta="Correlativo de la solicitud" nombre="correlativo" obligatorio maxlength="30" autocomplete="off" ayuda="No puede repetirse en la convocatoria." />
                <x-campo etiqueta="Fecha de recepción" nombre="fecha_recepcion" tipo="date" obligatorio :value="today()->toDateString()" :max="today()->toDateString()" />
                <x-campo etiqueta="Colaborador que recibe" nombre="id_colaborador_receptor" obligatorio :opciones="$colaboradores" :value="$colaboradorActual" />
            </div>
        </fieldset>

        <fieldset>
            <legend class="mb-4 font-titulos text-xl/7 font-semibold">Candidato</legend>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-campo etiqueta="Primer nombre" nombre="primer_nombre" obligatorio maxlength="50" autocomplete="off" />
                <x-campo etiqueta="Segundo nombre" nombre="segundo_nombre" maxlength="50" autocomplete="off" />
                <x-campo etiqueta="Primer apellido" nombre="primer_apellido" obligatorio maxlength="50" autocomplete="off" />
                <x-campo etiqueta="Segundo apellido" nombre="segundo_apellido" maxlength="50" autocomplete="off" />
                <x-campo etiqueta="DNI" nombre="dni" inputmode="numeric" maxlength="13" autocomplete="off" ayuda="13 dígitos, sin guiones. Déjelo vacío si no tiene." />
                <x-campo etiqueta="Fecha de nacimiento" nombre="fecha_nacimiento" tipo="date" :max="today()->subDay()->toDateString()" />
                <x-campo etiqueta="Sexo" nombre="id_sexo" :opciones="$sexos" />
            </div>
        </fieldset>

        <fieldset>
            <legend class="mb-4 font-titulos text-xl/7 font-semibold">Cuidador</legend>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-campo etiqueta="Primer nombre del cuidador" nombre="cuidador_primer_nombre" obligatorio maxlength="50" autocomplete="off" />
                <x-campo etiqueta="Segundo nombre del cuidador" nombre="cuidador_segundo_nombre" maxlength="50" autocomplete="off" />
                <x-campo etiqueta="Primer apellido del cuidador" nombre="cuidador_primer_apellido" obligatorio maxlength="50" autocomplete="off" />
                <x-campo etiqueta="Segundo apellido del cuidador" nombre="cuidador_segundo_apellido" maxlength="50" autocomplete="off" />
                <x-campo etiqueta="DNI del cuidador" nombre="cuidador_dni" inputmode="numeric" maxlength="13" autocomplete="off" ayuda="Si ya está registrado, se reutiliza esa persona." />
                <x-campo etiqueta="Teléfono del cuidador" nombre="cuidador_telefono" tipo="tel" maxlength="25" autocomplete="off" />
                <x-campo etiqueta="Parentesco con el candidato" nombre="id_parentesco" obligatorio :opciones="$parentescos" />
            </div>
        </fieldset>

        <fieldset>
            <legend class="mb-4 font-titulos text-xl/7 font-semibold">Hogar y valoración</legend>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-campo etiqueta="Comunidad" nombre="id_comunidad" obligatorio :opciones="$comunidades" />
                <x-campo etiqueta="Tiempo de traslado (minutos)" nombre="minutos_traslado" tipo="number" min="0" max="600" />
                <div class="sm:col-span-2">
                    <x-campo etiqueta="Dirección del hogar" nombre="direccion" tipo="textarea" obligatorio maxlength="500" />
                </div>
                <x-campo etiqueta="Valoración de necesidad espiritual" nombre="valoracion_espiritual" tipo="number" min="1" max="10" ayuda="Escala de 1 a 10." />
            </div>
        </fieldset>

        <x-aviso>Si faltan fecha de nacimiento, sexo, traslado o valoración, el expediente queda incompleto y se completa desde la lista antes de seleccionar.</x-aviso>

        <div class="flex flex-col gap-3 sm:flex-row-reverse">
            <x-boton type="submit">Registrar solicitud</x-boton>
            <x-boton variante="secundario" :href="route('solicitudes.index')">Cancelar</x-boton>
        </div>
    </form>
</x-layouts.app>
