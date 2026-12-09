<?php

namespace App\Models;

use Database\Factories\EstadoSolicitudReembolsoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoSolicitudReembolso extends ModelBase
{
    /** @use HasFactory<EstadoSolicitudReembolsoFactory> */
    use HasFactory;

    protected $table = 'estado_solicitud_reembolso';

    protected $primaryKey = 'id_estado_solicitud_reembolso';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function solicitudesReembolso(): HasMany
    {
        return $this->hasMany(SolicitudReembolso::class, 'id_estado_solicitud_reembolso', 'id_estado_solicitud_reembolso');
    }

    public function bitacorasSolicitudReembolsoComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraSolicitudReembolso::class, 'id_estado_anterior', 'id_estado_solicitud_reembolso');
    }

    public function bitacorasSolicitudReembolsoComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraSolicitudReembolso::class, 'id_estado_nuevo', 'id_estado_solicitud_reembolso');
    }
}
