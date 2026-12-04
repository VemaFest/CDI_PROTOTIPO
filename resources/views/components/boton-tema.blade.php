<button
    type="button"
    data-cambiar-tema
    aria-pressed="false"
    aria-label="Cambiar a modo oscuro"
    {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 rounded-md border border-borde bg-superficie px-4 py-2 text-sm font-medium text-texto hover:border-primario focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primario']) }}
>
    <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
    </svg>
    <span data-texto-tema>Modo oscuro</span>
</button>
