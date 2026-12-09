<?php

namespace App\Models;

use Database\Factories\IndicadorFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Indicador extends ModelBase
{
    /** @use HasFactory<IndicadorFactory> */
    use HasFactory;

    protected $table = 'indicador';

    protected $primaryKey = 'id_indicador';

    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function metasIndicador(): HasMany
    {
        return $this->hasMany(MetaIndicador::class, 'id_indicador', 'id_indicador');
    }
}
