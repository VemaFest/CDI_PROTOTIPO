<?php

namespace App\Models;

use Database\Factories\PruebaLaboratorioFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (tipo IN ('HEMOGRAMA', 'VIH', 'ESPUTO', 'HECES', 'ORINA', 'RAYOS_X', 'OTRA'))
 * - CHECK ((tipo = 'OTRA') = (descripcion_otra IS NOT NULL))
 * - CREATE UNIQUE INDEX uq_prueba_laboratorio_tipo ON salud.prueba_laboratorio (id_chequeo, tipo) WHERE tipo <> 'OTRA'
 */
class PruebaLaboratorio extends ModelBase
{
    /** @use HasFactory<PruebaLaboratorioFactory> */
    use HasFactory;

    protected $table = 'prueba_laboratorio';

    protected $primaryKey = 'id_prueba';

    protected $fillable = [
        'id_chequeo',
        'tipo',
        'descripcion_otra',
        'hallazgos',
    ];

    public function chequeo(): BelongsTo
    {
        return $this->belongsTo(ChequeoMedico::class, 'id_chequeo', 'id_chequeo');
    }

    public function adjuntosSalud(): HasMany
    {
        return $this->hasMany(AdjuntoSalud::class, 'id_prueba', 'id_prueba');
    }
}
