<?php

namespace App\Models;

use Database\Factories\EstadoAvisoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoAviso extends ModelBase
{
    /** @use HasFactory<EstadoAvisoFactory> */
    use HasFactory;

    protected $table = 'estado_aviso';

    protected $primaryKey = 'id_estado_aviso';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function avisos(): HasMany
    {
        return $this->hasMany(Aviso::class, 'id_estado_aviso', 'id_estado_aviso');
    }

    public function bitacorasAvisoComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraAviso::class, 'id_estado_anterior', 'id_estado_aviso');
    }

    public function bitacorasAvisoComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraAviso::class, 'id_estado_nuevo', 'id_estado_aviso');
    }
}
