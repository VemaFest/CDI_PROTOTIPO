<?php

namespace App\Models;

use Database\Factories\EstadoAsignacionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoAsignacion extends ModelBase
{
    /** @use HasFactory<EstadoAsignacionFactory> */
    use HasFactory;

    protected $table = 'estado_asignacion';

    protected $primaryKey = 'id_estado_asignacion';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function asignaciones(): HasMany
    {
        return $this->hasMany(Asignacion::class, 'id_estado_asignacion', 'id_estado_asignacion');
    }

    public function bitacorasAsignacionComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraAsignacion::class, 'id_estado_anterior', 'id_estado_asignacion');
    }

    public function bitacorasAsignacionComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraAsignacion::class, 'id_estado_nuevo', 'id_estado_asignacion');
    }
}
