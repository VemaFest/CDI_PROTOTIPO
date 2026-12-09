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
}
