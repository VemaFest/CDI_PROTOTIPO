<?php

namespace App\Models;

use Database\Factories\BitacoraSolicitudReembolsoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraSolicitudReembolso extends Model
{
    /** @use HasFactory<BitacoraSolicitudReembolsoFactory> */
    use HasFactory;

    protected $table = 'bitacora_solicitud_reembolso';

    protected $primaryKey = 'id_bitacora_solicitud_reembolso';

    public $timestamps = false;

    protected $fillable = [
        'id_solicitud_reembolso',
        'id_estado_anterior',
        'id_estado_nuevo',
        'fecha_cambio',
        'id_usuario',
        'observaciones',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_cambio' => 'datetime',
        ];
    }

    public function solicitudReembolso(): BelongsTo
    {
        return $this->belongsTo(SolicitudReembolso::class, 'id_solicitud_reembolso', 'id_solicitud_reembolso');
    }

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(EstadoSolicitudReembolso::class, 'id_estado_anterior', 'id_estado_solicitud_reembolso');
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(EstadoSolicitudReembolso::class, 'id_estado_nuevo', 'id_estado_solicitud_reembolso');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }
}
