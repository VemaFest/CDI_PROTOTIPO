<?php

namespace App\Models;

use Database\Factories\EstadoCupoSolicitudFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoCupoSolicitud extends ModelBase
{
    /** @use HasFactory<EstadoCupoSolicitudFactory> */
    use HasFactory;

    protected $table = 'estado_cupo_solicitud';

    protected $primaryKey = 'id_estado_cupo_solicitud';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function solicitudes(): HasMany
    {
        return $this->hasMany(Solicitud::class, 'id_estado_cupo_solicitud', 'id_estado_cupo_solicitud');
    }

    public function bitacorasSolicitudComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraSolicitud::class, 'id_estado_anterior', 'id_estado_cupo_solicitud');
    }

    public function bitacorasSolicitudComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraSolicitud::class, 'id_estado_nuevo', 'id_estado_cupo_solicitud');
    }
}
