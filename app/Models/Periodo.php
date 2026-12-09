<?php

namespace App\Models;

use Database\Factories\PeriodoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (extract(month FROM fecha_inicio) = 7 AND extract(day FROM fecha_inicio) = 1)
 * - CHECK (fecha_fin = (fecha_inicio + interval '1 year')::date - 1)
 */
class Periodo extends ModelBase
{
    /** @use HasFactory<PeriodoFactory> */
    use HasFactory;

    protected $table = 'periodo';

    protected $primaryKey = 'id_periodo';

    protected $fillable = [
        'fecha_inicio',
        'fecha_fin',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
        ];
    }

    public function secciones(): HasMany
    {
        return $this->hasMany(Seccion::class, 'id_periodo', 'id_periodo');
    }

    public function convocatoria(): HasOne
    {
        return $this->hasOne(Convocatoria::class, 'id_periodo', 'id_periodo');
    }

    public function sesiones(): HasMany
    {
        return $this->hasMany(Sesion::class, 'id_periodo', 'id_periodo');
    }

    public function situacionesParticipante(): HasMany
    {
        return $this->hasMany(SituacionParticipante::class, 'id_periodo', 'id_periodo');
    }

    public function distribucionesAyuda(): HasMany
    {
        return $this->hasMany(DistribucionAyuda::class, 'id_periodo', 'id_periodo');
    }

    public function metasIndicador(): HasMany
    {
        return $this->hasMany(MetaIndicador::class, 'id_periodo', 'id_periodo');
    }

    public function reconocimientos(): HasMany
    {
        return $this->hasMany(Reconocimiento::class, 'id_periodo', 'id_periodo');
    }

    public function cierrePeriodo(): HasOne
    {
        return $this->hasOne(CierrePeriodo::class, 'id_periodo', 'id_periodo');
    }
}
