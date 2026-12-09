<?php

namespace App\Models;

use Database\Factories\EstadoEnvioPpiFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoEnvioPpi extends ModelBase
{
    /** @use HasFactory<EstadoEnvioPpiFactory> */
    use HasFactory;

    protected $table = 'estado_envio_ppi';

    protected $primaryKey = 'id_estado_envio_ppi';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function enviosPpi(): HasMany
    {
        return $this->hasMany(EnvioPpi::class, 'id_estado_envio_ppi', 'id_estado_envio_ppi');
    }

    public function bitacorasEnvioPpiComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraEnvioPpi::class, 'id_estado_anterior', 'id_estado_envio_ppi');
    }

    public function bitacorasEnvioPpiComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraEnvioPpi::class, 'id_estado_nuevo', 'id_estado_envio_ppi');
    }
}
