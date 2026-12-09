<?php

namespace App\Models;

use Database\Factories\BitacoraRespuestaCompassionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraRespuestaCompassion extends Model
{
    /** @use HasFactory<BitacoraRespuestaCompassionFactory> */
    use HasFactory;

    protected $table = 'bitacora_respuesta_compassion';

    protected $primaryKey = 'id_bitacora_respuesta_compassion';

    public $timestamps = false;

    protected $fillable = [
        'id_respuesta_compassion',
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

    public function respuestaCompassion(): BelongsTo
    {
        return $this->belongsTo(RespuestaCompassion::class, 'id_respuesta_compassion', 'id_respuesta_compassion');
    }

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(EstadoRespuestaCompassion::class, 'id_estado_anterior', 'id_estado_respuesta_compassion');
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(EstadoRespuestaCompassion::class, 'id_estado_nuevo', 'id_estado_respuesta_compassion');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }
}
