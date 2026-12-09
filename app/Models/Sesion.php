<?php

namespace App\Models;

use Database\Factories\SesionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (hora_fin > hora_inicio)
 */
class Sesion extends ModelBase
{
    /** @use HasFactory<SesionFactory> */
    use HasFactory;

    protected $table = 'sesion';

    protected $primaryKey = 'id_sesion';

    protected $fillable = [
        'id_periodo',
        'id_contenido',
        'fecha_sesion',
        'hora_inicio',
        'hora_fin',
        'id_colaborador_responsable',
        'id_estado_sesion',
        'fecha_registro',
        'id_colaborador_programa',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_sesion' => 'date',
            'fecha_registro' => 'datetime',
        ];
    }

    public function periodo(): BelongsTo
    {
        return $this->belongsTo(Periodo::class, 'id_periodo', 'id_periodo');
    }

    public function contenido(): BelongsTo
    {
        return $this->belongsTo(ContenidoCurricular::class, 'id_contenido', 'id_contenido');
    }

    public function estadoSesion(): BelongsTo
    {
        return $this->belongsTo(EstadoSesion::class, 'id_estado_sesion', 'id_estado_sesion');
    }

    public function colaboradorResponsable(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_responsable', 'id_colaborador');
    }

    public function colaboradorPrograma(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_programa', 'id_colaborador');
    }

    public function sesionesSeccion(): HasMany
    {
        return $this->hasMany(SesionSeccion::class, 'id_sesion', 'id_sesion');
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'id_sesion', 'id_sesion');
    }

    public function bitacorasSesion(): HasMany
    {
        return $this->hasMany(BitacoraSesion::class, 'id_sesion', 'id_sesion');
    }

    public function registroRacion(): HasOne
    {
        return $this->hasOne(RegistroRacion::class, 'id_sesion', 'id_sesion');
    }
}
