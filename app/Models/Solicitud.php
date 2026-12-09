<?php

namespace App\Models;

use Database\Factories\SolicitudFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (minutos_traslado >= 0)
 * - CHECK (valoracion_espiritual BETWEEN 1 AND 10)
 */
class Solicitud extends ModelBase
{
    /** @use HasFactory<SolicitudFactory> */
    use HasFactory;

    protected $table = 'solicitud';

    protected $primaryKey = 'id_solicitud';

    protected $fillable = [
        'id_convocatoria',
        'correlativo',
        'id_candidato',
        'vinculo_desde',
        'fecha_recepcion',
        'id_comunidad_recepcion',
        'domicilio_recepcion',
        'minutos_traslado',
        'valoracion_espiritual',
        'id_colaborador_receptor',
        'id_estado_cupo_solicitud',
        'fecha_decision_cupo',
        'id_colaborador_registra_cupo',
        'motivo_cupo',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'vinculo_desde' => 'datetime',
            'fecha_recepcion' => 'datetime',
            'minutos_traslado' => 'integer',
            'valoracion_espiritual' => 'integer',
            'fecha_decision_cupo' => 'datetime',
        ];
    }

    public function convocatoria(): BelongsTo
    {
        return $this->belongsTo(Convocatoria::class, 'id_convocatoria', 'id_convocatoria');
    }

    public function comunidadRecepcion(): BelongsTo
    {
        return $this->belongsTo(Comunidad::class, 'id_comunidad_recepcion', 'id_comunidad');
    }

    public function estadoCupoSolicitud(): BelongsTo
    {
        return $this->belongsTo(EstadoCupoSolicitud::class, 'id_estado_cupo_solicitud', 'id_estado_cupo_solicitud');
    }

    public function colaboradorReceptor(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_receptor', 'id_colaborador');
    }

    public function colaboradorRegistraCupo(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_registra_cupo', 'id_colaborador');
    }

    public function candidato(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'id_candidato', 'id_persona');
    }

    public function enviosPpi(): HasMany
    {
        return $this->hasMany(EnvioPpi::class, 'id_solicitud', 'id_solicitud');
    }

    public function entrevista(): HasOne
    {
        return $this->hasOne(Entrevista::class, 'id_solicitud', 'id_solicitud');
    }

    public function bitacorasSolicitud(): HasMany
    {
        return $this->hasMany(BitacoraSolicitud::class, 'id_solicitud', 'id_solicitud');
    }

    /** Vínculo familiar vigente al recibir la solicitud (FK compuesta id_candidato + vinculo_desde). */
    public function vinculo(): ?VinculoFamiliar
    {
        return once(fn () => VinculoFamiliar::with('cuidador', 'parentesco', 'hogar.comunidad')
            ->where('id_candidato', $this->id_candidato)
            ->where('vigente_desde', $this->vinculo_desde)
            ->first());
    }

    public function estaSeleccionada(): bool
    {
        return $this->estadoCupoSolicitud->codigo === 'SELECCIONADA';
    }

    /**
     * Datos que faltan para considerar completo el expediente. Criterio propuesto:
     * los criterios exactos son una cuestión pendiente de CU-04.1.
     *
     * @return list<string>
     */
    public function datosPendientes(): array
    {
        return array_keys(array_filter([
            'fecha de nacimiento' => $this->candidato->fecha_nacimiento === null,
            'sexo' => $this->candidato->id_sexo === null,
            'tiempo de traslado' => $this->minutos_traslado === null,
            'valoración espiritual' => $this->valoracion_espiritual === null,
        ]));
    }

    public function expedienteCompleto(): bool
    {
        return $this->datosPendientes() === [];
    }

    public function ultimoEnvio(): ?EnvioPpi
    {
        return $this->enviosPpi->sortByDesc('id_envio')->first();
    }

    /** @return 'sin_enviar'|'enviado'|'aprobado'|'rechazado' */
    public function estadoPpi(): string
    {
        $envio = $this->ultimoEnvio();

        if ($envio === null) {
            return 'sin_enviar';
        }

        return match ($envio->respuestaCompassion?->estadoRespuestaCompassion->codigo) {
            'APROBADO' => 'aprobado',
            'RECHAZADO' => 'rechazado',
            default => 'enviado',
        };
    }

    /** Motivo por el que no procede la matrícula (RN-01, RN-02, A1, A2), o null si procede. */
    public function impedimentoDeMatricula(): ?string
    {
        $participante = Participante::withTrashed()->find($this->id_candidato);

        return match (true) {
            $participante !== null => "Ya tiene matrícula activa ({$participante->codigo_participante}).",
            ! $this->estaSeleccionada() => 'El candidato no fue seleccionado.',
            $this->estadoPpi() === 'rechazado' => 'Resolución no habilitante: Compassion rechazó el PPI.',
            $this->estadoPpi() !== 'aprobado' => 'Sin resolución: el PPI no tiene respuesta aprobada de Compassion.',
            ! $this->expedienteCompleto() || $this->entrevista === null => 'El expediente está incompleto.',
            default => null,
        };
    }
}
