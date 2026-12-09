<?php

namespace App\Models;

use Database\Factories\CasoSeguimientoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (proxima_revision >= fecha_apertura)
 * - CHECK (fecha_cierre >= fecha_apertura)
 */
class CasoSeguimiento extends ModelBase
{
    /** @use HasFactory<CasoSeguimientoFactory> */
    use HasFactory;

    protected $table = 'caso_seguimiento';

    protected $primaryKey = 'id_caso_seguimiento';

    protected $fillable = [
        'id_participante',
        'fecha_apertura',
        'situacion',
        'apoyo_acordado',
        'id_colaborador_responsable',
        'proxima_revision',
        'id_estado_caso_seguimiento',
        'fecha_cierre',
        'resultado_cierre',
        'id_usuario_registro',
        'fecha_registro',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_apertura' => 'date',
            'proxima_revision' => 'date',
            'fecha_cierre' => 'date',
            'fecha_registro' => 'datetime',
        ];
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'id_participante', 'id_participante');
    }

    public function estadoCasoSeguimiento(): BelongsTo
    {
        return $this->belongsTo(EstadoCasoSeguimiento::class, 'id_estado_caso_seguimiento', 'id_estado_caso_seguimiento');
    }

    public function colaboradorResponsable(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_responsable', 'id_colaborador');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }

    public function revisionesSeguimiento(): HasMany
    {
        return $this->hasMany(RevisionSeguimiento::class, 'id_caso_seguimiento', 'id_caso_seguimiento');
    }

    public function bitacorasCasoSeguimiento(): HasMany
    {
        return $this->hasMany(BitacoraCasoSeguimiento::class, 'id_caso_seguimiento', 'id_caso_seguimiento');
    }
}
