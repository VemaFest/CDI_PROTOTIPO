@props(['estado'])

<x-estado :tipo="['sin_enviar' => 'neutral', 'enviado' => 'informacion', 'aprobado' => 'exito', 'rechazado' => 'error'][$estado]">
    {{ \App\Models\Ingreso::ESTADOS_PPI[$estado] }}
</x-estado>
