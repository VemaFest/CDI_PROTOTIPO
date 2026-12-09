<?php

namespace App\Models;

use Database\Factories\AsistenciaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (modalidad IN ('ORDINARIA', 'REPOSICION'))
 * - CHECK (fecha_correccion >= fecha_captura)
 * - CHECK ((fecha_correccion IS NULL) = (id_colaborador_corrige IS NULL))
 */
class Asistencia extends ModelBase
{
    /** @use HasFactory<AsistenciaFactory> */
    use HasFactory;

    protected $table = 'asistencia';

    protected $primaryKey = 'id_asistencia';

    protected $fillable = [
        'id_sesion',
        'id_participante',
        'id_seccion_registro',
        'id_estado_asistencia',
        'modalidad',
        'id_colaborador_tutor',
        'fecha_captura',
        'fecha_correccion',
        'id_colaborador_corrige',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_captura' => 'datetime',
            'fecha_correccion' => 'datetime',
        ];
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'id_participante', 'id_participante');
    }

    public function estadoAsistencia(): BelongsTo
    {
        return $this->belongsTo(EstadoAsistencia::class, 'id_estado_asistencia', 'id_estado_asistencia');
    }

    public function colaboradorTutor(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_tutor', 'id_colaborador');
    }

    public function colaboradorCorrige(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_corrige', 'id_colaborador');
    }

    public function sesion(): BelongsTo
    {
        return $this->belongsTo(Sesion::class, 'id_sesion', 'id_sesion');
    }

    public function seccionRegistro(): BelongsTo
    {
        return $this->belongsTo(Seccion::class, 'id_seccion_registro', 'id_seccion');
    }

    public function bitacorasAsistencia(): HasMany
    {
        return $this->hasMany(BitacoraAsistencia::class, 'id_asistencia', 'id_asistencia');
    }
}
