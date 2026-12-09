<?php

namespace App\Models;

use Database\Factories\EstadoCasoSeguimientoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoCasoSeguimiento extends ModelBase
{
    /** @use HasFactory<EstadoCasoSeguimientoFactory> */
    use HasFactory;

    protected $table = 'estado_caso_seguimiento';

    protected $primaryKey = 'id_estado_caso_seguimiento';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function casosSeguimiento(): HasMany
    {
        return $this->hasMany(CasoSeguimiento::class, 'id_estado_caso_seguimiento', 'id_estado_caso_seguimiento');
    }

    public function bitacorasCasoSeguimientoComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraCasoSeguimiento::class, 'id_estado_anterior', 'id_estado_caso_seguimiento');
    }

    public function bitacorasCasoSeguimientoComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraCasoSeguimiento::class, 'id_estado_nuevo', 'id_estado_caso_seguimiento');
    }
}
