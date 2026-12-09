<?php

namespace App\Models;

use Database\Factories\AreaCierreFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AreaCierre extends ModelBase
{
    /** @use HasFactory<AreaCierreFactory> */
    use HasFactory;

    protected $table = 'area_cierre';

    protected $primaryKey = 'id_area';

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

    public function tiposReporte(): HasMany
    {
        return $this->hasMany(TipoReporte::class, 'id_area', 'id_area');
    }
}
