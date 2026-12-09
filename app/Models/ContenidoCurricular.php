<?php

namespace App\Models;

use Database\Factories\ContenidoCurricularFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (tipo IN ('LECCION', 'ACTIVIDAD'))
 * - CHECK (orden_leccion > 0)
 */
class ContenidoCurricular extends ModelBase
{
    /** @use HasFactory<ContenidoCurricularFactory> */
    use HasFactory;

    protected $table = 'contenido_curricular';

    protected $primaryKey = 'id_contenido';

    protected $fillable = [
        'id_malla',
        'tipo',
        'tema',
        'objetivo',
        'orden_leccion',
        'descripcion',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'orden_leccion' => 'integer',
        ];
    }

    public function malla(): BelongsTo
    {
        return $this->belongsTo(MallaCurricular::class, 'id_malla', 'id_malla');
    }

    public function recursosContenido(): HasMany
    {
        return $this->hasMany(RecursoContenido::class, 'id_contenido', 'id_contenido');
    }

    public function sesiones(): HasMany
    {
        return $this->hasMany(Sesion::class, 'id_contenido', 'id_contenido');
    }
}
