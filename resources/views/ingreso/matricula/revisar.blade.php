{{-- Proceso 04 · CU-04.1, paso 6: confirmación explícita antes de guardar (RN-03). --}}
<x-layouts.app titulo="Confirmar matrícula" grupo="Ingreso" proceso="04">
    <form method="POST" action="{{ route('matricula.store', $candidato['id']) }}" class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4 sm:p-6">
        @csrf
        <input type="hidden" name="codigo" value="{{ $matricula['codigo'] }}">
        <input type="hidden" name="correlativo" value="{{ $matricula['correlativo'] }}">

        <h2 class="text-xl/7">Datos de la matrícula</h2>

        <dl class="datos">
            <div><dt>Candidato</dt><dd>{{ $candidato['solicitante'] }}</dd></div>
            <div><dt>Cuidador</dt><dd>{{ $candidato['cuidador'] }}</dd></div>
            <div><dt>Código del participante</dt><dd>{{ $matricula['codigo'] }}</dd></div>
            <div><dt>Correlativo</dt><dd class="tabular-nums">{{ $matricula['correlativo'] }}</dd></div>
        </dl>

        <x-aviso titulo="Confirmación">Revise los datos. La matrícula se guarda completa o no se guarda. Si cancela, no se registra nada.</x-aviso>

        <div class="flex flex-col gap-3 sm:flex-row-reverse">
            <x-boton type="submit">Confirmar matrícula</x-boton>
            <x-boton variante="secundario" :href="route('matricula.cancelar', $candidato['id'])">Cancelar</x-boton>
        </div>
    </form>
</x-layouts.app>
