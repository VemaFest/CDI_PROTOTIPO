<?php

namespace App\Models;

use Database\Factories\AsignacionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - EXCLUDE USING gist ( id_participante WITH =, tstzrange(vigente_desde, vigente_hasta, '[)') WITH && ) WHERE (deleted_at IS NULL AND id_seccion IS NOT NULL)
 * - CHECK (id_seccion IS NULL OR vigente_desde IS NOT NULL)
 * - CHECK (vigente_hasta IS NULL OR (vigente_desde IS NOT NULL AND vigente_hasta > vigente_desde))
 */
class Asignacion extends ModelBase
{
    /** @use HasFactory<AsignacionFactory> */
    use HasFactory;

    protected $table = 'asignacion';

    protected $primaryKey = 'id_asignacion';

    protected $fillable = [
        'id_participante',
        'id_seccion',
        'id_estado_asignacion',
        'fecha_registro',
        'vigente_desde',
        'vigente_hasta',
        'motivo_pendiente',
        'id_colaborador_asigna',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_registro' => 'datetime',
            'vigente_desde' => 'datetime',
            'vigente_hasta' => 'datetime',
        ];
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'id_participante', 'id_participante');
    }

    public function seccion(): BelongsTo
    {
        return $this->belongsTo(Seccion::class, 'id_seccion', 'id_seccion');
    }

    public function estadoAsignacion(): BelongsTo
    {
        return $this->belongsTo(EstadoAsignacion::class, 'id_estado_asignacion', 'id_estado_asignacion');
    }

    public function colaboradorAsigna(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_asigna', 'id_colaborador');
    }

    public function avisos(): HasMany
    {
        return $this->hasMany(Aviso::class, 'id_asignacion', 'id_asignacion');
    }

    public function bitacorasAsignacion(): HasMany
    {
        return $this->hasMany(BitacoraAsignacion::class, 'id_asignacion', 'id_asignacion');
    }
}
