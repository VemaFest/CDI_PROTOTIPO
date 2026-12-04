@props(['variante' => 'primario', 'type' => 'button'])

<button
    type="{{ $type }}"
    {{ $attributes->class([
        'inline-flex h-11 items-center justify-center gap-2 rounded-md border px-4 text-sm/5 font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primario disabled:cursor-not-allowed disabled:opacity-50 lg:h-10',
        'border-primario bg-primario text-superficie hover:enabled:opacity-90' => $variante === 'primario',
        'border-neutral bg-superficie text-texto hover:enabled:border-primario' => $variante === 'secundario',
        'border-error bg-superficie text-error hover:enabled:bg-fondo' => $variante === 'peligro',
    ]) }}
>
    @if ($variante === 'peligro')
        <span aria-hidden="true">✕</span>
    @endif
    {{ $slot }}
</button>
