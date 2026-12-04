{{-- Procesos 09 a 17 · Servicios y seguimiento. Datos de ejemplo; una celda es texto o [tipo, texto] de estado. --}}
<x-layouts.app :titulo="$titulo" :grupo="$grupo ?? 'Servicios y seguimiento'" :proceso="$proceso">
    @foreach ($secciones as $i => $s)
        <section aria-labelledby="titulo-{{ $i }}" class="flex flex-col gap-4">
            <div class="flex flex-col gap-1">
                <h2 id="titulo-{{ $i }}">{{ $s['titulo'] }}</h2>
                @isset($s['nota'])
                    <p class="text-sm/5 text-texto/70">{{ $s['nota'] }}</p>
                @endisset
            </div>

            @isset($s['totales'])
                <dl class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                    @foreach ($s['totales'] as $etiqueta => $valor)
                        <div class="flex flex-col gap-1 rounded-lg border border-borde bg-superficie p-4">
                            <dt class="text-sm/5 text-texto/70">{{ $etiqueta }}</dt>
                            <dd class="font-titulos text-4xl/[44px] font-bold tabular-nums">{{ $valor }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endisset

            <div class="overflow-hidden rounded-lg border border-borde bg-superficie">
                <table class="tabla">
                    <thead>
                        <tr>
                            @foreach ($s['columnas'] as $columna)
                                <th scope="col">{{ $columna }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($s['filas'] as $fila)
                            <tr>
                                @foreach ($fila as $j => $celda)
                                    <td data-etiqueta="{{ $s['columnas'][$j] }}" @class(['font-medium' => $j === 0])>
                                        @if (is_array($celda))
                                            <x-estado :tipo="$celda[0]">{{ $celda[1] }}</x-estado>
                                        @else
                                            {{ $celda }}
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endforeach
</x-layouts.app>
