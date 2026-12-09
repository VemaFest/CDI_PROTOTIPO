<?php

namespace App\Models;

use Database\Factories\SeccionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (cupo_maximo BETWEEN 1 AND 32)
 * - CHECK (fecha_cierre >= fecha_apertura)
 */
class Seccion extends ModelBase
{
    /** @use HasFactory<SeccionFactory> */
    use HasFactory;

    protected $table = 'seccion';

    protected $primaryKey = 'id_seccion';

    protected $fillable = [
        'id_grupo',
        'id_periodo',
        'letra',
        'cupo_maximo',
        'fecha_apertura',
        'fecha_cierre',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'cupo_maximo' => 'integer',
            'fecha_apertura' => 'datetime',
            'fecha_cierre' => 'datetime',
        ];
    }

    public function grupo(): BelongsTo
    {
        return $this->belongsTo(Grupo::class, 'id_grupo', 'id_grupo');
    }

    public function periodo(): BelongsTo
    {
        return $this->belongsTo(Periodo::class, 'id_periodo', 'id_periodo');
    }

    public function seccionesMalla(): HasMany
    {
        return $this->hasMany(SeccionMalla::class, 'id_seccion', 'id_seccion');
    }

    public function horariosSeccion(): HasMany
    {
        return $this->hasMany(HorarioSeccion::class, 'id_seccion', 'id_seccion');
    }

    public function tutoresSeccion(): HasMany
    {
        return $this->hasMany(TutorSeccion::class, 'id_seccion', 'id_seccion');
    }

    public function asignaciones(): HasMany
    {
        return $this->hasMany(Asignacion::class, 'id_seccion', 'id_seccion');
    }

    public function sesionesSeccion(): HasMany
    {
        return $this->hasMany(SesionSeccion::class, 'id_seccion', 'id_seccion');
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'id_seccion_registro', 'id_seccion');
    }
}
