<?php

namespace App\Models;

use Database\Factories\ComunidadFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comunidad extends ModelBase
{
    /** @use HasFactory<ComunidadFactory> */
    use HasFactory;

    protected $table = 'comunidad';

    protected $primaryKey = 'id_comunidad';

    protected $fillable = [
        'nombre_comunidad',
    ];

    public function hogares(): HasMany
    {
        return $this->hasMany(Hogar::class, 'id_comunidad', 'id_comunidad');
    }

    public function solicitudes(): HasMany
    {
        return $this->hasMany(Solicitud::class, 'id_comunidad_recepcion', 'id_comunidad');
    }
}
