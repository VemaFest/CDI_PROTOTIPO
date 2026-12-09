<?php

namespace App\Models;

use Database\Factories\RutaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ruta extends ModelBase
{
    /** @use HasFactory<RutaFactory> */
    use HasFactory;

    protected $table = 'ruta';

    protected $primaryKey = 'id_ruta';

    protected $fillable = [
        'nombre',
        'activa',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
        ];
    }

    public function paradasRuta(): HasMany
    {
        return $this->hasMany(ParadaRuta::class, 'id_ruta', 'id_ruta');
    }

    public function recorridos(): HasMany
    {
        return $this->hasMany(Recorrido::class, 'id_ruta', 'id_ruta');
    }
}
