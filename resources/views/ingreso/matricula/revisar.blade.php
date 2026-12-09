{{-- Proceso 04 · CU-04.1, paso 6: confirmación explícita antes de guardar (RN-03). --}}
<x-layouts.app titulo="Confirmar matrícula" grupo="Ingreso" proceso="04">
    <form method="POST" action="{{ route('matricula.store', $solicitud) }}" class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4 sm:p-6">
        @csrf
        @foreach ($matricula as $campo => $valor)
            <input type="hidden" name="{{ $campo }}" value="{{ $valor }}">
        @endforeach

        <h2 class="text-xl/7">Datos de la matrícula</h2>

        <dl class="datos">
            <div><dt>Candidato</dt><dd>{{ $solicitud->candidato->nombre_completo }}</dd></div>
            <div><dt>Cuidador</dt><dd>{{ $solicitud->vinculo()?->cuidador->nombre_completo ?? '—' }}</dd></div>
            <div><dt>Código del participante</dt><dd>{{ $matricula['codigo_participante'] }}</dd></div>
            <div><dt>Correlativo</dt><dd class="tabular-nums">{{ $matricula['correlativo_matricula'] }}</dd></div>
            <div><dt>Fecha de matrícula</dt><dd class="tabular-nums">{{ \Illuminate\Support\Facades\Date::parse($matricula['fecha_matricula'])->format('d/m/Y') }}</dd></div>
        </dl>

        <x-aviso titulo="Confirmación">Revise los datos. La matrícula se guarda completa o no se guarda. Si cancela, no se registra nada.</x-aviso>

        <div class="flex flex-col gap-3 sm:flex-row-reverse">
            <x-boton type="submit">Confirmar matrícula</x-boton>
            <x-boton variante="secundario" :href="route('matricula.cancelar', $solicitud)">Cancelar</x-boton>
        </div>
    </form>
</x-layouts.app>
