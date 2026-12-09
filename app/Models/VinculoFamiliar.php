<?php

namespace App\Models;

use Database\Factories\VinculoFamiliarFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - EXCLUDE USING gist ( id_candidato WITH =, tstzrange(vigente_desde, vigente_hasta, '[)') WITH && ) WHERE (deleted_at IS NULL)
 * - CHECK (id_candidato <> id_cuidador)
 * - CHECK (vigente_hasta > vigente_desde)
 */
class VinculoFamiliar extends ModelBase
{
    /** @use HasFactory<VinculoFamiliarFactory> */
    use HasFactory;

    protected $table = 'vinculo_familiar';

    protected $primaryKey = 'id_vinculo_familiar';

    protected $fillable = [
        'id_candidato',
        'vigente_desde',
        'id_hogar',
        'id_cuidador',
        'id_parentesco',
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

    public function candidato(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'id_candidato', 'id_persona');
    }

    public function hogar(): BelongsTo
    {
        return $this->belongsTo(Hogar::class, 'id_hogar', 'id_hogar');
    }

    public function cuidador(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'id_cuidador', 'id_persona');
    }

    public function parentesco(): BelongsTo
    {
        return $this->belongsTo(Parentesco::class, 'id_parentesco', 'id_parentesco');
    }
}
