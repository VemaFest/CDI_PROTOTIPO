<?php

namespace App\Models;

use Database\Factories\TipoReporteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (proceso_origen IN (6, 7) OR proceso_origen BETWEEN 9 AND 18)
 */
class TipoReporte extends ModelBase
{
    /** @use HasFactory<TipoReporteFactory> */
    use HasFactory;

    protected $table = 'tipo_reporte';

    protected $primaryKey = 'id_tipo_reporte';

    protected $fillable = [
        'id_area',
        'proceso_origen',
        'nombre',
        'requerido',
        'activo',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'proceso_origen' => 'integer',
            'requerido' => 'boolean',
            'activo' => 'boolean',
        ];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(AreaCierre::class, 'id_area', 'id_area');
    }

    public function reportesCierre(): HasMany
    {
        return $this->hasMany(ReporteCierre::class, 'id_tipo_reporte', 'id_tipo_reporte');
    }
}
