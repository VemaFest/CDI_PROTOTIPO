<?php

namespace App\Models;

use Database\Factories\GrupoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (edad_minima BETWEEN 0 AND edad_maxima)
 */
class Grupo extends ModelBase
{
    /** @use HasFactory<GrupoFactory> */
    use HasFactory;

    protected $table = 'grupo';

    protected $primaryKey = 'id_grupo';

    protected $fillable = [
        'nombre',
        'edad_minima',
        'edad_maxima',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'edad_minima' => 'integer',
            'edad_maxima' => 'integer',
        ];
    }

    public function secciones(): HasMany
    {
        return $this->hasMany(Seccion::class, 'id_grupo', 'id_grupo');
    }
}
