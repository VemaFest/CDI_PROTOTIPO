<?php

namespace App\Models;

use Database\Factories\TutorSeccionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - EXCLUDE USING gist ( id_seccion WITH =, tstzrange(vigente_desde, vigente_hasta, '[)') WITH && ) WHERE (deleted_at IS NULL)
 * - CHECK (vigente_hasta > vigente_desde)
 */
class TutorSeccion extends ModelBase
{
    /** @use HasFactory<TutorSeccionFactory> */
    use HasFactory;

    protected $table = 'tutor_seccion';

    protected $primaryKey = 'id_tutor_seccion';

    protected $fillable = [
        'id_seccion',
        'id_colaborador',
        'vigente_desde',
        'vigente_hasta',
        'motivo_cambio',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'vigente_desde' => 'datetime',
            'vigente_hasta' => 'datetime',
        ];
    }

    public function seccion(): BelongsTo
    {
        return $this->belongsTo(Seccion::class, 'id_seccion', 'id_seccion');
    }

    public function colaborador(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador', 'id_colaborador');
    }
}
