<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

/** Consultas y reglas comunes del grupo «Ingreso» (procesos 01 a 04). */
class Ingreso
{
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
        'numeric' => 'Debe ser un número.',
        'max' => 'Supera el máximo permitido (:max).',
        'min' => 'Debe ser como mínimo :min.',
        'between' => 'Debe estar entre :min y :max.',
        'digits' => 'Debe tener :digits dígitos, sin guiones.',
        'date' => 'Debe ser una fecha válida.',
        'before' => 'Debe ser anterior a hoy.',
        'before_or_equal' => 'No puede ser una fecha futura.',
        'email' => 'Escriba un correo válido.',
        'in' => 'Seleccione una opción válida.',
        'exists' => 'Seleccione una opción válida.',
        'unique' => 'Ese valor ya está registrado.',
        'different' => 'No puede ser el mismo DNI del candidato.',
        'file' => 'No se pudo cargar el archivo.',
        'uploaded' => 'No se pudo cargar el archivo; revise su tamaño.',
        'mimes' => 'Formato no admitido (:values).',
    ];

    /** Identificador de un estado de catálogo por su código. */
    public static function estado(string $catalogo, string $codigo): int
    {
        /** @var class-string<Model> $catalogo */
        return $catalogo::query()->where('codigo', $codigo)->firstOrFail()->getKey();
    }

    /** Colaborador que actúa: el ligado al usuario autenticado. */
    public static function colaboradorActual(): int
    {
        return Auth::user()?->id_colaborador ?? abort(403, 'Su usuario no está ligado a un colaborador.');
    }

    /** Convocatoria del período que contiene la fecha de hoy. */
    public static function convocatoriaActual(): ?Convocatoria
    {
        return Convocatoria::with('periodo', 'estadoConvocatoria')
            ->whereHas('periodo', fn (Builder $periodo) => $periodo
                ->whereDate('fecha_inicio', '<=', today())
                ->whereDate('fecha_fin', '>=', today()))
            ->first();
    }

    public static function convocatoriaAbierta(): ?Convocatoria
    {
        $convocatoria = self::convocatoriaActual();

        return $convocatoria?->estadoConvocatoria->codigo === 'ABIERTA' ? $convocatoria : null;
    }

    /**
     * Expedientes de la convocatoria actual.
     * shortcut: sin paginación (una convocatoria son decenas de solicitudes); paginar si crece.
     *
     * @return Collection<int, Solicitud>
     */
    public static function solicitudes(): Collection
    {
        return Solicitud::with('candidato', 'estadoCupoSolicitud', 'entrevista', 'enviosPpi.respuestaCompassion.estadoRespuestaCompassion')
            ->where('id_convocatoria', self::convocatoriaActual()?->id_convocatoria)
            ->orderBy('id_solicitud')
            ->get();
    }

    /** @return array<int, string> */
    public static function colaboradores(): array
    {
        return Colaborador::with('persona')->where('activo', true)->get()
            ->mapWithKeys(fn (Colaborador $c): array => [$c->id_colaborador => $c->persona->nombre_completo])
            ->sort()
            ->all();
    }

    public static function siguienteCorrelativo(): int
    {
        return (int) Participante::withTrashed()->pluck('correlativo_matricula')->filter(fn (string $c): bool => ctype_digit($c))->max() + 1;
    }

    /**
     * Cifras del dashboard (convocatoria actual).
     *
     * @return array<string, int>
     */
    public static function resumen(): array
    {
        $solicitudes = self::solicitudes();
        $seleccionadas = $solicitudes->filter->estaSeleccionada();
        $matriculados = Participante::whereIn('id_participante', $solicitudes->pluck('id_candidato'))->pluck('id_participante');
        $ppi = $solicitudes->countBy(fn (Solicitud $s): string => $s->estadoPpi());
        $entrevistadas = $solicitudes->whereNotNull('entrevista');

        return [
            'cupo' => self::convocatoriaActual()?->cupo_ingreso ?? 0,
            'solicitudes' => $solicitudes->count(),
            'seleccionados' => $seleccionadas->count(),
            'matriculados' => $matriculados->count(),
            'por_matricular' => $seleccionadas->whereNotIn('id_candidato', $matriculados)->count(),
            'sin_completar' => $solicitudes->reject->expedienteCompleto()->count(),
            'sin_entrevista' => $seleccionadas->whereNull('entrevista')->count(),
            'entrevistados' => $entrevistadas->count(),
            'ppi_sin_enviar' => $entrevistadas->filter(fn (Solicitud $s): bool => $s->estadoPpi() === 'sin_enviar')->count(),
            'ppi_esperando' => $ppi['enviado'] ?? 0,
            'ppi_aprobados' => $ppi['aprobado'] ?? 0,
            'ppi_rechazados' => $ppi['rechazado'] ?? 0,
        ];
    }
}
