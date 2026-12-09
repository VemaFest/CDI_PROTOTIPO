@props(['tipo' => 'neutral'])

{{-- Estado con ícono y texto, además del color (manual de identidad, 2.6). --}}
<span {{ $attributes->class([
    'inline-flex items-center gap-1 rounded-full border bg-superficie px-2 text-xs/5 font-medium whitespace-nowrap',
    'border-exito text-exito' => $tipo === 'exito',
    'border-advertencia text-advertencia' => $tipo === 'advertencia',
    'border-error text-error' => $tipo === 'error',
    'border-informacion text-informacion' => $tipo === 'informacion',
    'border-neutral text-neutral' => $tipo === 'neutral',
]) }}><span aria-hidden="true">{{ ['exito' => '✓', 'advertencia' => '!', 'error' => '✕', 'informacion' => 'i'][$tipo] ?? '•' }}</span> {{ $slot }}</span>
