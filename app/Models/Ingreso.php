<?php

namespace App\Models;

/**
 * Expedientes de ejemplo del grupo «Ingreso» (procesos 01 a 04).
 *
 * shortcut: los datos viven en la sesión y se pierden al expirar; pasar a Eloquent cuando el prototipo use base de datos.
 *
 * @phpstan-type Expediente array{
 *     id: int,
 *     solicitante: string,
 *     cuidador: string,
 *     fecha_solicitud: string,
 *     traslado_minutos: int,
 *     necesidad_espiritual: string,
 *     expediente_completo: bool,
 *     seleccionado: bool,
 *     entrevista: array{fecha: string, entrevistador: string, observaciones: string}|null,
 *     ppi: string,
 *     historial_ppi: list<array{fecha: string, evento: string}>,
 *     matricula: array{codigo: string, correlativo: int, fecha: string}|null,
 * }
 * @phpstan-type Datos array{convocatoria_abierta: bool, expedientes: array<int, Expediente>}
 */
class Ingreso
{
    /** Cupo del período por defecto (PRODUCT.md, proceso 01). */
    public const CUPO = 25;

    /** @var list<string> */
    public const NECESIDADES_ESPIRITUALES = ['Alta', 'Media', 'Baja'];

    /** @var array<string, string> */
    public const ESTADOS_PPI = [
        'sin_enviar' => 'Sin enviar',
        'enviado' => 'Enviado',
        'aprobado' => 'Aprobado',
        'rechazado' => 'Rechazado',
    ];

    /**
     * Mensajes de validación en español; cada error se muestra debajo de su campo.
     *
     * @var array<string, string>
     */
    public const MENSAJES_DE_VALIDACION = [
        'required' => 'Este campo es obligatorio.',
        'string' => 'Debe ser texto.',
        'integer' => 'Debe ser un número entero.',
        'max' => 'Supera el máximo permitido (:max).',
        'min' => 'Debe ser como mínimo :min.',
        'date' => 'Debe ser una fecha válida.',
        'before_or_equal' => 'No puede ser una fecha futura.',
        'in' => 'Seleccione una opción válida.',
    ];

    /**
     * @return Datos
     */
    public static function cargar(): array
    {
        return session('ingreso') ?? self::ejemplo();
    }

    /**
     * @param  Datos  $datos
     */
    public static function guardar(array $datos): void
    {
        session(['ingreso' => $datos]);
    }

    /** Descarta los cambios de la sesión; la próxima lectura vuelve a los datos de ejemplo. */
    public static function restablecer(): void
    {
        session()->forget('ingreso');
    }

    /**
     * @return Expediente
     */
    public static function expediente(int $id): array
    {
        return self::cargar()['expedientes'][$id] ?? abort(404);
    }

    /**
     * @param  array<string, mixed>  $cambios
     */
    public static function actualizar(int $id, array $cambios): void
    {
        $datos = self::cargar();
        $datos['expedientes'][$id] = array_merge(self::expediente($id), $cambios);
        self::guardar($datos);
    }

    public static function cantidadSeleccionados(): int
    {
        return collect(self::cargar()['expedientes'])->where('seleccionado', true)->count();
    }

    /**
     * Cifras del dashboard, calculadas de los expedientes (procesos 01 a 04).
     *
     * @return array{solicitudes: int, seleccionados: int, matriculados: int, por_matricular: int, sin_completar: int, sin_entrevista: int, entrevistados: int, ppi_sin_enviar: int, ppi_esperando: int, ppi_aprobados: int, ppi_rechazados: int}
     */
    public static function resumen(): array
    {
        $e = collect(self::cargar()['expedientes']);
        $matriculados = $e->whereNotNull('matricula')->count();

        return [
            'solicitudes' => $e->count(),
            'seleccionados' => self::cantidadSeleccionados(),
            'matriculados' => $matriculados,
            'por_matricular' => $e->where('seleccionado', true)->whereNull('matricula')->count(),
            'sin_completar' => $e->where('expediente_completo', false)->count(),
            'sin_entrevista' => $e->whereNull('entrevista')->count(),
            'entrevistados' => $e->whereNotNull('entrevista')->count(),
            'ppi_aprobados' => $e->where('ppi', 'aprobado')->count(),
            'ppi_rechazados' => $e->where('ppi', 'rechazado')->count(),
            'ppi_sin_enviar' => $e->where('ppi', 'sin_enviar')->count(),
            'ppi_esperando' => $e->where('ppi', 'enviado')->count(),
        ];
    }

    public static function siguienteCorrelativo(): int
    {
        return collect(self::cargar()['expedientes'])->max('matricula.correlativo') + 1;
    }

    /**
     * Motivo por el que no procede la matrícula (RN-01, RN-02, A1, A2), o null si procede.
     *
     * @param  Expediente  $expediente
     */
    public static function impedimentoDeMatricula(array $expediente): ?string
    {
        return match (true) {
            ! $expediente['seleccionado'] => 'El candidato no fue seleccionado.',
            $expediente['ppi'] === 'rechazado' => 'Resolución no habilitante: Compassion rechazó el PPI.',
            $expediente['ppi'] !== 'aprobado' => 'Sin resolución: el PPI no tiene respuesta aprobada de Compassion.',
            ! $expediente['expediente_completo'] || $expediente['entrevista'] === null => 'El expediente está incompleto.',
            $expediente['matricula'] !== null => "Ya tiene matrícula activa ({$expediente['matricula']['codigo']}).",
            default => null,
        };
    }

    /**
     * @return Datos
     */
    private static function ejemplo(): array
    {
        $entrevista = fn (int $n): array => [
            'fecha' => sprintf('%02d/11/2026', 2 + $n),
            'entrevistador' => 'Tutor de ejemplo',
            'observaciones' => 'Observaciones de ejemplo.',
        ];
        $envio = fn (int $n): array => ['fecha' => sprintf('%02d/11/2026', 12 + $n), 'evento' => 'PPI enviado al facilitador.'];
        $respuesta = fn (int $n, string $resultado): array => ['fecha' => sprintf('%02d/11/2026', 20 + $n), 'evento' => "Respuesta de Compassion: {$resultado}."];

        // [seleccionado, expediente completo, ¿entrevista?, estado PPI, ¿matrícula?]
        $casos = [
            1 => [true, true, true, 'aprobado', false],
            2 => [true, true, true, 'aprobado', false],
            3 => [true, true, true, 'rechazado', false],
            4 => [true, true, true, 'enviado', false],
            5 => [true, true, true, 'aprobado', true],
            6 => [true, true, false, 'sin_enviar', false],
            7 => [false, true, false, 'sin_enviar', false],
            8 => [false, false, false, 'sin_enviar', false],
        ];

        $expedientes = [];

        foreach ($casos as $n => [$seleccionado, $completo, $conEntrevista, $ppi, $conMatricula]) {
            $expedientes[$n] = [
                'id' => $n,
                'solicitante' => "Solicitante de ejemplo {$n}",
                'cuidador' => "Cuidador de ejemplo {$n}",
                'fecha_solicitud' => sprintf('%02d/10/2026', 5 + $n),
                'traslado_minutos' => 5 * $n,
                'necesidad_espiritual' => self::NECESIDADES_ESPIRITUALES[$n % 3],
                'expediente_completo' => $completo,
                'seleccionado' => $seleccionado,
                'entrevista' => $conEntrevista ? $entrevista($n) : null,
                'ppi' => $ppi,
                'historial_ppi' => match ($ppi) {
                    'sin_enviar' => [],
                    'enviado' => [$envio($n)],
                    default => [$envio($n), $respuesta($n, $ppi === 'aprobado' ? 'aprobado' : 'rechazado')],
                },
                'matricula' => $conMatricula ? ['codigo' => "Ejemplo-{$n}", 'correlativo' => 1, 'fecha' => '01/12/2026'] : null,
            ];
        }

        return ['convocatoria_abierta' => true, 'expedientes' => $expedientes];
    }
}
