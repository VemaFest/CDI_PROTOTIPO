{{-- Proceso 02 · Expediente de entrevista: tablas entrevista, anexo y rutas_archivo. --}}
@php($entrevista = $solicitud->entrevista)
<x-layouts.app :titulo="$solicitud->candidato->nombre_completo" grupo="Ingreso" proceso="02">
    <section aria-labelledby="titulo-solicitud" class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4 sm:p-6">
        <h2 id="titulo-solicitud" class="text-xl/7">Solicitud y datos del cuidador</h2>

        <dl class="datos">
            <div><dt>Candidato</dt><dd>{{ $solicitud->candidato->nombre_completo }}</dd></div>
            <div><dt>Cuidador</dt><dd>{{ $vinculo?->cuidador->nombre_completo ?? '—' }}</dd></div>
            <div><dt>Parentesco</dt><dd>{{ $vinculo?->parentesco->nombre_parentesco ?? '—' }}</dd></div>
            <div><dt>Teléfono del cuidador</dt><dd class="tabular-nums">{{ $vinculo?->cuidador->telefono ?? '—' }}</dd></div>
            <div><dt>Comunidad</dt><dd>{{ $vinculo?->hogar->comunidad->nombre_comunidad ?? '—' }}</dd></div>
            <div><dt>Dirección</dt><dd class="font-normal">{{ $solicitud->domicilio_recepcion ?? '—' }}</dd></div>
            <div><dt>Fecha de recepción</dt><dd class="tabular-nums">{{ $solicitud->fecha_recepcion->format('d/m/Y') }}</dd></div>
            <div><dt>Tiempo de traslado</dt><dd class="tabular-nums">{{ $solicitud->minutos_traslado }} min</dd></div>
            <div><dt>Necesidad espiritual</dt><dd class="tabular-nums">{{ $solicitud->valoracion_espiritual }} de 10</dd></div>
        </dl>
    </section>

    @if ($entrevista)
        <section aria-labelledby="titulo-entrevista" class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4 sm:p-6">
            <div class="flex flex-wrap items-center gap-3">
                <h2 id="titulo-entrevista" class="text-xl/7">Entrevista y ficha PPI</h2>
                <x-estado tipo="exito">Registrada</x-estado>
            </div>

            <dl class="datos">
                <div><dt>Fecha</dt><dd class="tabular-nums">{{ $entrevista->fecha_entrevista->format('d/m/Y') }}</dd></div>
                <div><dt>Entrevistador</dt><dd>{{ $entrevista->colaboradorEntrevistador->persona->nombre_completo }}</dd></div>
                <div><dt>Cuidador informante</dt><dd>{{ $entrevista->cuidadorInformante->nombre_completo }}</dd></div>
                <div><dt>Versión del formulario</dt><dd>{{ $entrevista->version_formulario }}</dd></div>
                <div><dt>Anexo</dt><dd>{{ $entrevista->anexo?->nombre ?? 'Sin anexo' }}</dd></div>
                <div><dt>Foto del participante</dt><dd>{{ $entrevista->rutasArchivo?->foto_participante ? 'Cargada' : 'Sin cargar' }}</dd></div>
                <div><dt>Archivo PPI</dt><dd>{{ $entrevista->rutasArchivo?->archivo_ppi ? 'Cargado' : 'Sin cargar' }}</dd></div>
                <div><dt>Foto de la vivienda</dt><dd>{{ $entrevista->rutasArchivo?->foto_vivienda ? 'Cargada' : 'Sin cargar' }}</dd></div>
                <div class="sm:col-span-2"><dt>Observaciones</dt><dd class="font-normal">{{ $entrevista->observaciones ?: '—' }}</dd></div>
            </dl>
        </section>
    @else
        <form method="POST" action="{{ route('entrevistas.store', $solicitud) }}" enctype="multipart/form-data" class="flex flex-col gap-8 rounded-lg border border-borde bg-superficie p-4 sm:p-6">
            @csrf

            @if ($errors->any())
                <x-aviso tipo="error">No se registró la entrevista. Revise los campos marcados y vuelva a elegir los archivos.</x-aviso>
            @endif

            <fieldset>
                <legend class="mb-4 font-titulos text-xl/7 font-semibold">Registrar entrevista y ficha PPI</legend>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-campo etiqueta="Fecha de la entrevista" nombre="fecha_entrevista" tipo="date" :max="today()->toDateString()" obligatorio />
                    <x-campo etiqueta="Entrevistador" nombre="id_colaborador_entrevistador" :opciones="$colaboradores" :value="$colaboradorActual" obligatorio />
                    <x-campo etiqueta="Cuidador informante" nombre="id_cuidador_informante" :opciones="$vinculo ? [$vinculo->id_cuidador => $vinculo->cuidador->nombre_completo] : []" :value="$vinculo?->id_cuidador" obligatorio />
                    <x-campo etiqueta="Versión del formulario" nombre="version_formulario" value="Honduras 2019" maxlength="60" obligatorio />
                    <div class="sm:col-span-2">
                        <x-campo etiqueta="Observaciones" nombre="observaciones" tipo="textarea" maxlength="500" />
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend class="mb-4 font-titulos text-xl/7 font-semibold">Archivos</legend>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-campo etiqueta="Anexo de la entrevista" nombre="anexo" tipo="file" accept=".pdf,.jpg,.jpeg,.png" ayuda="PDF o imagen, máximo 5 MB." />
                    <x-campo etiqueta="Archivo PPI" nombre="archivo_ppi" tipo="file" accept=".pdf" ayuda="PDF, máximo 5 MB." />
                    <x-campo etiqueta="Foto del participante" nombre="foto_participante" tipo="file" accept=".jpg,.jpeg,.png" ayuda="JPG o PNG, máximo 5 MB." />
                    <x-campo etiqueta="Foto de la vivienda" nombre="foto_vivienda" tipo="file" accept=".jpg,.jpeg,.png" ayuda="JPG o PNG, máximo 5 MB." />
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
