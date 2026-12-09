<?php

namespace App\Models;

use Database\Factories\PatrocinadorFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patrocinador extends ModelBase
{
    /** @use HasFactory<PatrocinadorFactory> */
    use HasFactory;

    protected $table = 'patrocinador';

    protected $primaryKey = 'id_patrocinador';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function cartas(): HasMany
    {
        return $this->hasMany(Carta::class, 'id_patrocinador', 'id_patrocinador');
    }

    public function patrocinios(): HasMany
    {
        return $this->hasMany(Patrocinio::class, 'id_patrocinador', 'id_patrocinador');
    }

    public function regalos(): HasMany
    {
        return $this->hasMany(Regalo::class, 'id_patrocinador', 'id_patrocinador');
    }
}
