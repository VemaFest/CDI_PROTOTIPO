<?php

namespace App\Models;

use Database\Factories\EstadoSeguimientoSaludFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoSeguimientoSalud extends ModelBase
{
    /** @use HasFactory<EstadoSeguimientoSaludFactory> */
    use HasFactory;

    protected $table = 'estado_seguimiento_salud';

    protected $primaryKey = 'id_estado_seguimiento_salud';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function seguimientosSalud(): HasMany
    {
        return $this->hasMany(SeguimientoSalud::class, 'id_estado_seguimiento_salud', 'id_estado_seguimiento_salud');
    }

    public function bitacorasSeguimientoSaludComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraSeguimientoSalud::class, 'id_estado_anterior', 'id_estado_seguimiento_salud');
    }

    public function bitacorasSeguimientoSaludComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraSeguimientoSalud::class, 'id_estado_nuevo', 'id_estado_seguimiento_salud');
    }
}
