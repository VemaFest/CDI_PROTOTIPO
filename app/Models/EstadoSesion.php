<?php

namespace App\Models;

use Database\Factories\EstadoSesionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoSesion extends ModelBase
{
    /** @use HasFactory<EstadoSesionFactory> */
    use HasFactory;

    protected $table = 'estado_sesion';

    protected $primaryKey = 'id_estado_sesion';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function sesiones(): HasMany
    {
        return $this->hasMany(Sesion::class, 'id_estado_sesion', 'id_estado_sesion');
    }

    public function bitacorasSesionComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraSesion::class, 'id_estado_anterior', 'id_estado_sesion');
    }

    public function bitacorasSesionComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraSesion::class, 'id_estado_nuevo', 'id_estado_sesion');
    }
}
