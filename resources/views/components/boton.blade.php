@props(['variante' => 'primario', 'type' => 'button', 'href' => null])

@php
    $clases = [
        'inline-flex h-11 items-center justify-center gap-2 rounded-md border px-4 text-sm/5 font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primario disabled:cursor-not-allowed disabled:opacity-50 lg:h-10',
        'border-boton bg-boton text-sobre-boton hover:not-disabled:border-boton-hover hover:not-disabled:bg-boton-hover hover:not-disabled:text-sobre-boton-hover' => $variante === 'primario',
        'border-texto/60 bg-superficie text-texto not-dark:hover:not-disabled:bg-detalle/25 hover:not-disabled:border-primario' => $variante === 'secundario',
        'border-error bg-superficie text-error hover:not-disabled:bg-fondo' => $variante === 'peligro',
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($clases) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($clases) }}>
        @if ($variante === 'peligro')
            <span aria-hidden="true">✕</span>
        @endif
        {{ $slot }}
    </button>
@endif
