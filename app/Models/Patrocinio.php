<?php

namespace App\Models;

use Database\Factories\PatrocinioFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (vigente_hasta >= fecha_asignacion)
 * - CREATE UNIQUE INDEX uq_patrocinio_vigente ON ayudas.patrocinio (id_participante) WHERE vigente_hasta IS NULL AND deleted_at IS NULL
 */
class Patrocinio extends ModelBase
{
    /** @use HasFactory<PatrocinioFactory> */
    use HasFactory;

    protected $table = 'patrocinio';

    protected $primaryKey = 'id_patrocinio';

    protected $fillable = [
        'id_participante',
        'id_patrocinador',
        'id_estado_patrocinio',
        'fecha_asignacion',
        'vigente_hasta',
        'id_usuario_registro',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_asignacion' => 'date',
            'vigente_hasta' => 'date',
        ];
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'id_participante', 'id_participante');
    }

    public function patrocinador(): BelongsTo
    {
        return $this->belongsTo(Patrocinador::class, 'id_patrocinador', 'id_patrocinador');
    }

    public function estadoPatrocinio(): BelongsTo
    {
        return $this->belongsTo(EstadoPatrocinio::class, 'id_estado_patrocinio', 'id_estado_patrocinio');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }

    public function bitacorasPatrocinio(): HasMany
    {
        return $this->hasMany(BitacoraPatrocinio::class, 'id_patrocinio', 'id_patrocinio');
    }
}
