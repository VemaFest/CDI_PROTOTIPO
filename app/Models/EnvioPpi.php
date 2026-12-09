<?php

namespace App\Models;

use Database\Factories\EnvioPpiFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class EnvioPpi extends ModelBase
{
    /** @use HasFactory<EnvioPpiFactory> */
    use HasFactory;

    protected $table = 'envio_ppi';

    protected $primaryKey = 'id_envio';

    protected $fillable = [
        'id_solicitud',
        'id_estado_envio_ppi',
        'fecha_envio',
        'destinatario',
        'ruta_ppi_enviado',
        'ruta_foto_participante_enviada',
        'ruta_foto_vivienda_enviada',
        'observaciones',
        'id_colaborador_remitente',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_envio' => 'datetime',
        ];
    }

    public function solicitud(): BelongsTo
    {
        return $this->belongsTo(Solicitud::class, 'id_solicitud', 'id_solicitud');
    }

    public function estadoEnvioPpi(): BelongsTo
    {
        return $this->belongsTo(EstadoEnvioPpi::class, 'id_estado_envio_ppi', 'id_estado_envio_ppi');
    }

    public function colaboradorRemitente(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_remitente', 'id_colaborador');
    }

    public function respuestaCompassion(): HasOne
    {
        return $this->hasOne(RespuestaCompassion::class, 'id_envio', 'id_envio');
    }

    public function participante(): HasOne
    {
        return $this->hasOne(Participante::class, 'id_envio_ppi', 'id_envio');
    }

    public function bitacorasEnvioPpi(): HasMany
    {
        return $this->hasMany(BitacoraEnvioPpi::class, 'id_envio', 'id_envio');
    }
}
