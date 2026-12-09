<?php

namespace App\Models;

use Database\Factories\SolicitudReembolsoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SolicitudReembolso extends ModelBase
{
    /** @use HasFactory<SolicitudReembolsoFactory> */
    use HasFactory;

    protected $table = 'solicitud_reembolso';

    protected $primaryKey = 'id_solicitud_reembolso';

    protected $fillable = [
        'id_participante',
        'id_cuidador_solicitante',
        'fecha_recepcion',
        'id_estado_solicitud_reembolso',
        'id_usuario_registro',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_recepcion' => 'date',
        ];
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'id_participante', 'id_participante');
    }

    public function cuidadorSolicitante(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'id_cuidador_solicitante', 'id_persona');
    }

    public function estadoSolicitudReembolso(): BelongsTo
    {
        return $this->belongsTo(EstadoSolicitudReembolso::class, 'id_estado_solicitud_reembolso', 'id_estado_solicitud_reembolso');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }

    public function eventosTramite(): HasMany
    {
        return $this->hasMany(EventoTramite::class, 'id_solicitud_reembolso', 'id_solicitud_reembolso');
    }

    public function documentosSolicitud(): HasMany
    {
        return $this->hasMany(DocumentoSolicitud::class, 'id_solicitud_reembolso', 'id_solicitud_reembolso');
    }

    public function entregaCheque(): HasOne
    {
        return $this->hasOne(EntregaCheque::class, 'id_solicitud_reembolso', 'id_solicitud_reembolso');
    }

    public function bitacorasSolicitudReembolso(): HasMany
    {
        return $this->hasMany(BitacoraSolicitudReembolso::class, 'id_solicitud_reembolso', 'id_solicitud_reembolso');
    }
}
