{{-- Proceso 04 · CU-04.1, pasos 1 a 5. --}}
<x-layouts.app titulo="Registrar matrícula" grupo="Ingreso" proceso="04">
    <section aria-labelledby="titulo-consulta" class="flex flex-col gap-3">
        <h2 id="titulo-consulta" class="text-xl/7">Resolución y expediente</h2>

        <p class="text-base/6"><strong class="font-semibold">{{ $solicitud->candidato->nombre_completo }}</strong> <span class="text-texto/70">· Cuidador: {{ $solicitud->vinculo()?->cuidador->nombre_completo ?? '—' }}</span></p>

        <ul class="flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center sm:gap-x-4">
            <li class="flex items-center gap-2 text-sm/5">Resolución de Compassion (PPI): <x-estado-ppi :estado="$solicitud->estadoPpi()" /></li>
            <li class="flex items-center gap-2 text-sm/5">
                Expediente:
                @if ($solicitud->expedienteCompleto() && $solicitud->entrevista)
                    <x-estado tipo="exito">Completo</x-estado>
                @else
                    <x-estado tipo="advertencia">Incompleto</x-estado>
                @endif
            </li>
            <li class="flex items-center gap-2 text-sm/5">
                Matrícula activa:
                @if ($solicitud->candidato->participante)
                    <x-estado tipo="error">Ya tiene ({{ $solicitud->candidato->participante->codigo_participante }})</x-estado>
                @else
                    <x-estado tipo="exito">No tiene</x-estado>
                @endif
            </li>
        </ul>
    </section>

    @if ($impedimento)
        <x-aviso tipo="error" titulo="No procede la matrícula">{{ $impedimento }} No se registró ninguna matrícula.</x-aviso>
        <p><a href="{{ route('matricula.index') }}" class="accion">← Volver a candidatos seleccionados</a></p>
    @else
        <form method="POST" action="{{ route('matricula.revisar', $solicitud) }}" class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4 sm:p-6">
            @csrf

            <fieldset class="flex flex-col gap-4">
                <legend class="mb-4 font-titulos text-xl/7 font-semibold">Datos de la matrícula</legend>

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-campo
                        etiqueta="Código del participante"
                        nombre="codigo_participante"
                        obligatorio
                        maxlength="30"
                        autocomplete="off"
                        ayuda="No puede repetirse."
                    />
                    <x-campo
                        etiqueta="Correlativo"
                        nombre="correlativo_matricula"
                        maxlength="30"
                        inputmode="numeric"
                        autocomplete="off"
                        obligatorio
                        :value="$correlativoSugerido"
                        ayuda="Se sugiere el siguiente disponible."
                    />
                    <x-campo etiqueta="Fecha de matrícula" nombre="fecha_matricula" tipo="date" obligatorio :value="today()->toDateString()" :max="today()->toDateString()" />
                </div>
            </fieldset>

            <div class="flex flex-col gap-3 sm:flex-row-reverse">
                <x-boton type="submit">Revisar y confirmar</x-boton>
                <x-boton variante="secundario" :href="route('matricula.cancelar', $solicitud)">Cancelar</x-boton>
            </div>
        </form>
    @endif
</x-layouts.app>
