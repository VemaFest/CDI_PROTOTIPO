<?php

namespace App\Models;

use Database\Factories\BitacoraSolicitudFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraSolicitud extends Model
{
    /** @use HasFactory<BitacoraSolicitudFactory> */
    use HasFactory;

    protected $table = 'bitacora_solicitud';

    protected $primaryKey = 'id_bitacora_solicitud';

    public $timestamps = false;

    protected $fillable = [
        'id_solicitud',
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

    public function solicitud(): BelongsTo
    {
        return $this->belongsTo(Solicitud::class, 'id_solicitud', 'id_solicitud');
    }

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(EstadoCupoSolicitud::class, 'id_estado_anterior', 'id_estado_cupo_solicitud');
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(EstadoCupoSolicitud::class, 'id_estado_nuevo', 'id_estado_cupo_solicitud');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }
}
