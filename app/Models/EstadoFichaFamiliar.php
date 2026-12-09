<?php

namespace App\Models;

use Database\Factories\EstadoFichaFamiliarFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoFichaFamiliar extends ModelBase
{
    /** @use HasFactory<EstadoFichaFamiliarFactory> */
    use HasFactory;

    protected $table = 'estado_ficha_familiar';

    protected $primaryKey = 'id_estado_ficha_familiar';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function fichasFamiliar(): HasMany
    {
        return $this->hasMany(FichaFamiliar::class, 'id_estado_ficha_familiar', 'id_estado_ficha_familiar');
    }

    public function bitacorasFichaFamiliarComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraFichaFamiliar::class, 'id_estado_anterior', 'id_estado_ficha_familiar');
    }

    public function bitacorasFichaFamiliarComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraFichaFamiliar::class, 'id_estado_nuevo', 'id_estado_ficha_familiar');
    }
}
