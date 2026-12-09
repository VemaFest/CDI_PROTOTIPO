<?php

namespace App\Models;

use Database\Factories\RecursoContenidoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (tipo IN ('FISICO', 'ARCHIVO'))
 * - CHECK ((tipo = 'ARCHIVO' AND ruta_archivo IS NOT NULL AND cantidad IS NULL AND unidad_medida IS NULL) OR (tipo = 'FISICO' AND ruta_archivo IS NULL AND (cantidad IS NULL) = (unidad_medida IS NULL)))
 * - CHECK (cantidad > 0)
 */
class RecursoContenido extends ModelBase
{
    /** @use HasFactory<RecursoContenidoFactory> */
    use HasFactory;

    protected $table = 'recurso_contenido';

    protected $primaryKey = 'id_recurso';

    protected $fillable = [
        'id_contenido',
        'tipo',
        'nombre',
        'descripcion',
        'ruta_archivo',
        'cantidad',
        'unidad_medida',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'cantidad' => 'decimal:2',
        ];
    }

    public function contenido(): BelongsTo
    {
        return $this->belongsTo(ContenidoCurricular::class, 'id_contenido', 'id_contenido');
    }
}
