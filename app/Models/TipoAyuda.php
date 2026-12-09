<?php

namespace App\Models;

use Database\Factories\TipoAyudaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoAyuda extends ModelBase
{
    /** @use HasFactory<TipoAyudaFactory> */
    use HasFactory;

    protected $table = 'tipo_ayuda';

    protected $primaryKey = 'id_tipo_ayuda';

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

    public function distribucionesAyuda(): HasMany
    {
        return $this->hasMany(DistribucionAyuda::class, 'id_tipo_ayuda', 'id_tipo_ayuda');
    }
}
