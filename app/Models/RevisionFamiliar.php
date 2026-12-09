<?php

namespace App\Models;

use Database\Factories\RevisionFamiliarFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (fecha_programada = (fecha_base + interval '18 months')::date)
 * - CREATE UNIQUE INDEX uq_revision_familiar_abierta ON participantes.revision_familiar (id_participante) WHERE id_ficha IS NULL AND deleted_at IS NULL
 */
class RevisionFamiliar extends ModelBase
{
    /** @use HasFactory<RevisionFamiliarFactory> */
    use HasFactory;

    protected $table = 'revision_familiar';

    protected $primaryKey = 'id_revision';

    protected $fillable = [
        'id_participante',
        'fecha_base',
        'fecha_programada',
        'id_ficha',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_base' => 'date',
            'fecha_programada' => 'date',
        ];
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'id_participante', 'id_participante');
    }

    public function ficha(): BelongsTo
    {
        return $this->belongsTo(FichaFamiliar::class, 'id_ficha', 'id_ficha');
    }

    public function avisos(): HasMany
    {
        return $this->hasMany(Aviso::class, 'id_revision', 'id_revision');
    }
}
