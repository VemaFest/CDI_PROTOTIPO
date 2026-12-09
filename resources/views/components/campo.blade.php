@props([
    'etiqueta',
    'nombre',
    'tipo' => 'text',
    'obligatorio' => false,
    'ayuda' => null,
    'error' => null,
    'opciones' => null,
])

@php
    $mensajeDeError = $error ?? $errors->first($nombre);
    $idAyuda = $ayuda ? "{$nombre}-ayuda" : null;
    $idError = $mensajeDeError ? "{$nombre}-error" : null;
@endphp

<div class="flex flex-col gap-1">
    <label for="{{ $nombre }}" class="text-sm/5 font-medium">
        {{ $etiqueta }}
        @if ($obligatorio)
            <span class="font-normal text-texto/70">(obligatorio)</span>
        @endif
    </label>

    @php
        $atributosDelControl = $attributes->except('value')->class([
            'w-full rounded-md border bg-superficie px-3 text-base/6 text-texto focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-primario',
            'h-11' => ! in_array($tipo, ['textarea', 'file']),
            'py-2' => $tipo === 'textarea',
            'py-1.5 file:mr-3 file:rounded file:border-0 file:bg-secundario/10 file:px-3 file:py-1 file:text-sm/5 file:font-medium file:text-texto' => $tipo === 'file',
            'border-error' => $mensajeDeError,
            'border-texto/60' => ! $mensajeDeError,
        ]);
        $valor = old($nombre, $attributes->get('value'));
    @endphp

    @if ($opciones !== null)
        <select
            id="{{ $nombre }}"
            name="{{ $nombre }}"
            @required($obligatorio)
            @if ($mensajeDeError) aria-invalid="true" @endif
            @if ($idAyuda || $idError) aria-describedby="{{ trim("{$idAyuda} {$idError}") }}" @endif
            {{ $atributosDelControl }}
        >
            <option value="">Seleccione…</option>
            @foreach ($opciones as $valorDeOpcion => $texto)
                <option value="{{ $valorDeOpcion }}" @selected((string) $valor === (string) $valorDeOpcion)>{{ $texto }}</option>
            @endforeach
        </select>
    @elseif ($tipo === 'textarea')
        <textarea
            id="{{ $nombre }}"
            name="{{ $nombre }}"
            rows="3"
            @required($obligatorio)
            @if ($mensajeDeError) aria-invalid="true" @endif
            @if ($idAyuda || $idError) aria-describedby="{{ trim("{$idAyuda} {$idError}") }}" @endif
            {{ $atributosDelControl }}
        >{{ $valor }}</textarea>
    @else
        <input
            id="{{ $nombre }}"
            name="{{ $nombre }}"
            type="{{ $tipo }}"
            value="{{ $valor }}"
            @required($obligatorio)
            @if ($mensajeDeError) aria-invalid="true" @endif
            @if ($idAyuda || $idError) aria-describedby="{{ trim("{$idAyuda} {$idError}") }}" @endif
            {{ $atributosDelControl }}
        >
    @endif

    @if ($ayuda)
        <p id="{{ $idAyuda }}" class="text-xs/[18px] text-texto/70">{{ $ayuda }}</p>
    @endif

    @if ($mensajeDeError)
        <p id="{{ $idError }}" class="text-sm/5 font-medium text-error">
            <span aria-hidden="true">✕</span> {{ $mensajeDeError }}
        </p>
    @endif
</div>
