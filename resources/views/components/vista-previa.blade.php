@props(['oscuro' => false])

{{-- Vista previa de una paleta; el atributo data-paleta (o variables en línea) decide los colores. --}}
<figure {{ $attributes->class(['m-0 flex flex-col gap-3 rounded-md border border-borde bg-fondo p-4 text-texto', 'dark' => $oscuro]) }} inert>
    <figcaption class="text-xs/[18px] text-texto/70">Vista previa · {{ $oscuro ? 'Oscuro' : 'Claro' }}</figcaption>
    <p class="font-titulos text-xl/7 font-semibold text-primario">Matrícula</p>
    <div class="flex flex-col gap-2 rounded-md border border-borde bg-superficie p-3">
        <span class="h-1 w-12 rounded-full bg-acento"></span>
        <p class="text-base/6">Participante de ejemplo 1</p>
        <p class="text-sm/5 text-secundario">Texto secundario de ejemplo</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <x-boton>Guardar</x-boton>
        <x-boton variante="secundario">Cancelar</x-boton>
    </div>
    <div class="flex flex-wrap gap-2">
        <x-estado tipo="exito">Éxito</x-estado>
        <x-estado tipo="advertencia">Advertencia</x-estado>
        <x-estado tipo="error">Error</x-estado>
        <x-estado tipo="informacion">Información</x-estado>
        <x-estado tipo="neutral">Neutral</x-estado>
    </div>
</figure>
