<?php

namespace App\Models;

use Database\Factories\MallaCurricularFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (edad_minima BETWEEN 0 AND edad_maxima)
 */
class MallaCurricular extends ModelBase
{
    /** @use HasFactory<MallaCurricularFactory> */
    use HasFactory;

    protected $table = 'malla_curricular';

    protected $primaryKey = 'id_malla';

    protected $fillable = [
        'id_programa',
        'nombre',
        'version',
        'edad_minima',
        'edad_maxima',
        'descripcion',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'edad_minima' => 'integer',
            'edad_maxima' => 'integer',
        ];
    }

    public function programa(): BelongsTo
    {
        return $this->belongsTo(Programa::class, 'id_programa', 'id_programa');
    }

    public function seccionesMalla(): HasMany
    {
        return $this->hasMany(SeccionMalla::class, 'id_malla', 'id_malla');
    }

    public function contenidosCurricular(): HasMany
    {
        return $this->hasMany(ContenidoCurricular::class, 'id_malla', 'id_malla');
    }
}
