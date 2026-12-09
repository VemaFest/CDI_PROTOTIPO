@props(['tipo' => 'informacion', 'titulo' => null])

@php
    $icono = ['exito' => '✓', 'advertencia' => '!', 'error' => '✕', 'informacion' => 'i'][$tipo];
    $borde = ['exito' => 'border-exito', 'advertencia' => 'border-advertencia', 'error' => 'border-error', 'informacion' => 'border-informacion'][$tipo];
    $color = ['exito' => 'text-exito', 'advertencia' => 'text-advertencia', 'error' => 'text-error', 'informacion' => 'text-informacion'][$tipo];
@endphp

{{-- Aviso con ícono y texto, además del color (manual de identidad, 2.6). --}}
<div role="{{ $tipo === 'error' ? 'alert' : 'status' }}" {{ $attributes->class(['flex gap-3 rounded-md border bg-superficie p-4 text-sm/5', $borde]) }}>
    <span aria-hidden="true" @class(['font-bold', $color])>{{ $icono }}</span>
    <p>
        @if ($titulo)
            <span @class(['font-medium', $color])>{{ $titulo }}:</span>
        @endif
        {{ $slot }}
    </p>
</div>
