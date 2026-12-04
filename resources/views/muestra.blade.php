{{-- Muestra del diseño base. Todos los datos son de ejemplo. --}}
<x-layouts.app titulo="Matrícula" grupo="Ingreso" proceso="04">
    <section class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4 sm:p-6">
        <h2>Botones</h2>

        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">
            <x-boton>Guardar</x-boton>
            <x-boton variante="secundario">Cancelar</x-boton>
            <x-boton variante="peligro">Anular matrícula</x-boton>
            <x-boton disabled>No disponible</x-boton>
        </div>
    </section>

    <form class="flex flex-col gap-4 rounded-lg border border-borde bg-superficie p-4 sm:p-6" onsubmit="return false">
        <fieldset class="flex flex-col gap-4">
            <legend class="mb-4 font-titulos text-xl/7 font-semibold">Registrar matrícula</legend>

            <div class="grid gap-4 sm:grid-cols-2">
                <x-campo
                    etiqueta="Código del participante"
                    nombre="codigo"
                    obligatorio
                    ayuda="Formato por definir (cuestión pendiente de CU-04.1)."
                />

                <x-campo
                    etiqueta="Correlativo"
                    nombre="correlativo"
                    tipo="number"
                    obligatorio
                    value="0"
                    error="El correlativo debe ser mayor que cero."
                />
            </div>
        </fieldset>

        <x-aviso titulo="Confirmación">revise los datos. La matrícula se guarda completa o no se guarda (RN-03).</x-aviso>

        <div class="flex flex-col gap-3 sm:flex-row-reverse">
            <x-boton type="submit">Confirmar matrícula</x-boton>
            <x-boton variante="secundario">Cancelar</x-boton>
        </div>
    </form>

    <section class="flex flex-col gap-4">
        <h2>Matrículas registradas</h2>

        <div class="overflow-hidden rounded-lg border border-borde bg-superficie">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col">Participante</th>
                        <th scope="col" class="text-right">Correlativo</th>
                        <th scope="col">Estado</th>
                        <th scope="col"><span class="sr-only">Acciones</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ([
                        ['Ejemplo-1', 'Participante de ejemplo 1', 1, 'activa'],
                        ['Ejemplo-2', 'Participante de ejemplo 2', 2, 'pendiente'],
                        ['Ejemplo-3', 'Participante de ejemplo 3', 3, 'rechazada'],
                    ] as [$codigo, $participante, $correlativo, $estado])
                        <tr>
                            <td data-etiqueta="Código" class="font-medium">{{ $codigo }}</td>
                            <td data-etiqueta="Participante">{{ $participante }}</td>
                            <td data-etiqueta="Correlativo" class="text-right tabular-nums">{{ $correlativo }}</td>
                            <td data-etiqueta="Estado">
                                @switch($estado)
                                    @case('activa')
                                        <x-estado tipo="exito">Activa</x-estado>
                                        @break
                                    @case('pendiente')
                                        <x-estado tipo="advertencia">Pendiente</x-estado>
                                        @break
                                    @default
                                        <x-estado tipo="error">Rechazada</x-estado>
                                @endswitch
                            </td>
                            <td class="text-right">
                                <a href="#" class="font-medium text-primario underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-primario">
                                    Ver<span class="sr-only"> {{ $participante }}</span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="flex flex-col gap-4">
        <h2>Tabla sin registros</h2>

        <div class="overflow-hidden rounded-lg border border-borde bg-superficie">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col">Participante</th>
                        <th scope="col">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="3" class="py-8 text-center text-texto/70 max-sm:justify-center">No hay registros.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>
