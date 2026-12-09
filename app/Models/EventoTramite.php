<?php

namespace App\Models;

use Database\Factories\EventoTramiteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (tipo IN ('ENVIO', 'RESPUESTA'))
 * - CHECK ((tipo = 'RESPUESTA') = (id_estado_decision_reembolso IS NOT NULL))
 */
class EventoTramite extends ModelBase
{
    /** @use HasFactory<EventoTramiteFactory> */
    use HasFactory;

    protected $table = 'evento_tramite';

    protected $primaryKey = 'id_evento';

    protected $fillable = [
        'id_solicitud_reembolso',
        'tipo',
        'fecha_evento',
        'id_estado_decision_reembolso',
        'observaciones',
        'id_usuario_registro',
        'registrado_en',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_evento' => 'date',
            'registrado_en' => 'datetime',
        ];
    }

    public function solicitudReembolso(): BelongsTo
    {
        return $this->belongsTo(SolicitudReembolso::class, 'id_solicitud_reembolso', 'id_solicitud_reembolso');
    }

    public function estadoDecisionReembolso(): BelongsTo
    {
        return $this->belongsTo(EstadoDecisionReembolso::class, 'id_estado_decision_reembolso', 'id_estado_decision_reembolso');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }

    public function documentoSolicitud(): HasOne
    {
        return $this->hasOne(DocumentoSolicitud::class, 'id_evento_envio', 'id_evento');
    }

    public function bitacorasEventoTramite(): HasMany
    {
        return $this->hasMany(BitacoraEventoTramite::class, 'id_evento', 'id_evento');
    }
}
