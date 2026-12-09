<?php

namespace App\Models;

use Database\Factories\TipoActividadFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoActividad extends ModelBase
{
    /** @use HasFactory<TipoActividadFactory> */
    use HasFactory;

    protected $table = 'tipo_actividad';

    protected $primaryKey = 'id_tipo_actividad';

    protected $fillable = [
        'nombre',
        'activo',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function actividadesComunitaria(): HasMany
    {
        return $this->hasMany(ActividadComunitaria::class, 'id_tipo_actividad', 'id_tipo_actividad');
    }
}
