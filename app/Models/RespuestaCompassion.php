<?php

namespace App\Models;

use Database\Factories\RespuestaCompassionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (porcentaje_ppi BETWEEN 0 AND 100)
 * - CHECK ((fecha_respuesta IS NULL) = (id_colaborador_registra_respuesta IS NULL))
 */
class RespuestaCompassion extends ModelBase
{
    /** @use HasFactory<RespuestaCompassionFactory> */
    use HasFactory;

    protected $table = 'respuesta_compassion';

    protected $primaryKey = 'id_respuesta_compassion';

    protected $fillable = [
        'id_envio',
        'id_estado_respuesta_compassion',
        'fecha_respuesta',
        'porcentaje_ppi',
        'id_colaborador_registra_respuesta',
        'observaciones',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_respuesta' => 'datetime',
            'porcentaje_ppi' => 'decimal:2',
        ];
    }

    public function envio(): BelongsTo
    {
        return $this->belongsTo(EnvioPpi::class, 'id_envio', 'id_envio');
    }

    public function estadoRespuestaCompassion(): BelongsTo
    {
        return $this->belongsTo(EstadoRespuestaCompassion::class, 'id_estado_respuesta_compassion', 'id_estado_respuesta_compassion');
    }

    public function colaboradorRegistraRespuesta(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_registra_respuesta', 'id_colaborador');
    }

    public function bitacorasRespuestaCompassion(): HasMany
    {
        return $this->hasMany(BitacoraRespuestaCompassion::class, 'id_respuesta_compassion', 'id_respuesta_compassion');
    }
}
