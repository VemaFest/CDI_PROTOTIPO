<?php

namespace App\Models;

use Database\Factories\AvisoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK ((motivo = 'REVISION_FAMILIAR' AND id_revision IS NOT NULL AND id_asignacion IS NULL) OR (motivo = 'ASIGNACION_EDAD' AND id_asignacion IS NOT NULL AND id_revision IS NULL) OR (motivo = 'CAMBIO_FAMILIAR' AND id_revision IS NULL AND id_asignacion IS NULL))
 * - CHECK (fecha_resolucion >= fecha_emision)
 */
class Aviso extends ModelBase
{
    /** @use HasFactory<AvisoFactory> */
    use HasFactory;

    protected $table = 'aviso';

    protected $primaryKey = 'id_aviso';

    protected $fillable = [
        'id_participante',
        'motivo',
        'id_revision',
        'id_asignacion',
        'descripcion',
        'fecha_emision',
        'id_estado_aviso',
        'fecha_resolucion',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_emision' => 'datetime',
            'fecha_resolucion' => 'datetime',
        ];
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'id_participante', 'id_participante');
    }

    public function estadoAviso(): BelongsTo
    {
        return $this->belongsTo(EstadoAviso::class, 'id_estado_aviso', 'id_estado_aviso');
    }

    public function revision(): BelongsTo
    {
        return $this->belongsTo(RevisionFamiliar::class, 'id_revision', 'id_revision');
    }

    public function asignacion(): BelongsTo
    {
        return $this->belongsTo(Asignacion::class, 'id_asignacion', 'id_asignacion');
    }

    public function bitacorasAviso(): HasMany
    {
        return $this->hasMany(BitacoraAviso::class, 'id_aviso', 'id_aviso');
    }
}
