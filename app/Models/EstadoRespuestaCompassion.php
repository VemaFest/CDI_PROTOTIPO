<?php

namespace App\Models;

use Database\Factories\EstadoRespuestaCompassionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoRespuestaCompassion extends ModelBase
{
    /** @use HasFactory<EstadoRespuestaCompassionFactory> */
    use HasFactory;

    protected $table = 'estado_respuesta_compassion';

    protected $primaryKey = 'id_estado_respuesta_compassion';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function respuestasCompassion(): HasMany
    {
        return $this->hasMany(RespuestaCompassion::class, 'id_estado_respuesta_compassion', 'id_estado_respuesta_compassion');
    }

    public function bitacorasRespuestaCompassionComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraRespuestaCompassion::class, 'id_estado_anterior', 'id_estado_respuesta_compassion');
    }

    public function bitacorasRespuestaCompassionComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraRespuestaCompassion::class, 'id_estado_nuevo', 'id_estado_respuesta_compassion');
    }
}
