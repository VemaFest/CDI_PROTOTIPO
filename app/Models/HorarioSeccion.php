<?php

namespace App\Models;

use Database\Factories\HorarioSeccionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - EXCLUDE USING gist ( id_seccion WITH =, dia_semana WITH =, daterange(vigente_desde, vigente_hasta, '[]') WITH &&, tsrange(date '2000-01-01' + hora_inicio, date '2000-01-01' + hora_fin, '[)') WITH && ) WHERE (deleted_at IS NULL)
 * - CHECK (dia_semana BETWEEN 1 AND 7)
 * - CHECK (hora_fin > hora_inicio)
 * - CHECK (vigente_hasta >= vigente_desde)
 */
class HorarioSeccion extends ModelBase
{
    /** @use HasFactory<HorarioSeccionFactory> */
    use HasFactory;

    protected $table = 'horario_seccion';

    protected $primaryKey = 'id_horario';

    protected $fillable = [
        'id_seccion',
        'dia_semana',
        'hora_inicio',
        'hora_fin',
        'vigente_desde',
        'vigente_hasta',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'dia_semana' => 'integer',
            'vigente_desde' => 'date',
            'vigente_hasta' => 'date',
        ];
    }

    public function seccion(): BelongsTo
    {
        return $this->belongsTo(Seccion::class, 'id_seccion', 'id_seccion');
    }
}
