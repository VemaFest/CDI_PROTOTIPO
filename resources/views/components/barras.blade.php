@props(['filas', 'maximo' => 0])

{{--
    Gráfico de barras con CSS. Cada fila: [etiqueta, cifra, clase de fondo (token), porcentaje opcional, token opcional].
    La barra es decorativa; la etiqueta y la cifra llevan la información.
--}}
<ul {{ $attributes->class('flex flex-col gap-3') }}>
    @foreach ($filas as $fila)
        @php([$etiqueta, $cifra, $color] = $fila)
        @php($porcentaje = $fila[3] ?? null)
        @php($token = $fila[4] ?? null)
        @php($ancho = $porcentaje ?? ($maximo > 0 ? round($cifra / $maximo * 100) : 0))
        <li class="grid grid-cols-[1fr_auto] items-center gap-x-3 gap-y-1 sm:grid-cols-[11rem_1fr_4.5rem]">
            <span class="text-sm/5 font-medium">{{ $etiqueta }}</span>
            <span @if ($token) data-token="{{ $token }}" @endif class="font-titulos text-base/6 font-bold tabular-nums sm:order-3 sm:text-right">{{ $cifra }}</span>
            <span aria-hidden="true" class="col-span-2 h-4 overflow-hidden rounded-full border border-borde bg-superficie sm:order-2 sm:col-span-1">
                @if ($ancho > 0)
                    <span class="block h-full rounded-full border border-borde {{ $color }}" style="width: {{ $ancho }}%"></span>
                @endif
            </span>
        </li>
    @endforeach
</ul>
