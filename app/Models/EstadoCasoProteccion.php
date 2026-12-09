<?php

namespace App\Models;

use Database\Factories\EstadoCasoProteccionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoCasoProteccion extends ModelBase
{
    /** @use HasFactory<EstadoCasoProteccionFactory> */
    use HasFactory;

    protected $table = 'estado_caso_proteccion';

    protected $primaryKey = 'id_estado_caso_proteccion';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function casosProteccion(): HasMany
    {
        return $this->hasMany(CasoProteccion::class, 'id_estado_caso_proteccion', 'id_estado_caso_proteccion');
    }

    public function bitacorasCasoProteccionComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraCasoProteccion::class, 'id_estado_anterior', 'id_estado_caso_proteccion');
    }

    public function bitacorasCasoProteccionComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraCasoProteccion::class, 'id_estado_nuevo', 'id_estado_caso_proteccion');
    }
}
