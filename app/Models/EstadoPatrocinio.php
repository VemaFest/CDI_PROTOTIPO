<?php

namespace App\Models;

use Database\Factories\EstadoPatrocinioFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoPatrocinio extends ModelBase
{
    /** @use HasFactory<EstadoPatrocinioFactory> */
    use HasFactory;

    protected $table = 'estado_patrocinio';

    protected $primaryKey = 'id_estado_patrocinio';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function patrocinios(): HasMany
    {
        return $this->hasMany(Patrocinio::class, 'id_estado_patrocinio', 'id_estado_patrocinio');
    }

    public function bitacorasPatrocinioComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraPatrocinio::class, 'id_estado_anterior', 'id_estado_patrocinio');
    }

    public function bitacorasPatrocinioComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraPatrocinio::class, 'id_estado_nuevo', 'id_estado_patrocinio');
    }
}
