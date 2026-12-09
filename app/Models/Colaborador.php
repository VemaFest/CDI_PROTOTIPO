<?php

namespace App\Models;

use Database\Factories\ColaboradorFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Colaborador extends ModelBase
{
    /** @use HasFactory<ColaboradorFactory> */
    use HasFactory;

    protected $table = 'colaborador';

    protected $primaryKey = 'id_colaborador';

    public $incrementing = false;

    protected $fillable = [
        'id_colaborador',
        'rtn',
        'correo',
        'activo',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'id_colaborador', 'id_persona');
    }

    public function convocatorias(): HasMany
    {
        return $this->hasMany(Convocatoria::class, 'id_colaborador_apertura', 'id_colaborador');
    }

    public function solicitudesComoColaboradorReceptor(): HasMany
    {
        return $this->hasMany(Solicitud::class, 'id_colaborador_receptor', 'id_colaborador');
    }

    public function solicitudesComoColaboradorRegistraCupo(): HasMany
    {
        return $this->hasMany(Solicitud::class, 'id_colaborador_registra_cupo', 'id_colaborador');
    }

    public function enviosPpi(): HasMany
    {
        return $this->hasMany(EnvioPpi::class, 'id_colaborador_remitente', 'id_colaborador');
    }

    public function respuestasCompassion(): HasMany
    {
        return $this->hasMany(RespuestaCompassion::class, 'id_colaborador_registra_respuesta', 'id_colaborador');
    }

    public function participantes(): HasMany
    {
        return $this->hasMany(Participante::class, 'id_colaborador_matricula', 'id_colaborador');
    }

    public function tutoresSeccion(): HasMany
    {
        return $this->hasMany(TutorSeccion::class, 'id_colaborador', 'id_colaborador');
    }

    public function asignaciones(): HasMany
    {
        return $this->hasMany(Asignacion::class, 'id_colaborador_asigna', 'id_colaborador');
    }

    public function sesionesComoColaboradorResponsable(): HasMany
    {
        return $this->hasMany(Sesion::class, 'id_colaborador_responsable', 'id_colaborador');
    }

    public function sesionesComoColaboradorPrograma(): HasMany
    {
        return $this->hasMany(Sesion::class, 'id_colaborador_programa', 'id_colaborador');
    }

    public function asistenciasComoColaboradorTutor(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'id_colaborador_tutor', 'id_colaborador');
    }

    public function asistenciasComoColaboradorCorrige(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'id_colaborador_corrige', 'id_colaborador');
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'id_colaborador', 'id_colaborador');
    }

    public function entrevistas(): HasMany
    {
        return $this->hasMany(Entrevista::class, 'id_colaborador_entrevistador', 'id_colaborador');
    }

    public function recorridosComoColaboradorConductor(): HasMany
    {
        return $this->hasMany(Recorrido::class, 'id_colaborador_conductor', 'id_colaborador');
    }

    public function recorridosComoColaboradorTutor(): HasMany
    {
        return $this->hasMany(Recorrido::class, 'id_colaborador_tutor', 'id_colaborador');
    }

    public function eventosRecorrido(): HasMany
    {
        return $this->hasMany(EventoRecorrido::class, 'id_colaborador_tutor', 'id_colaborador');
    }

    public function actividadesComunitaria(): HasMany
    {
        return $this->hasMany(ActividadComunitaria::class, 'id_colaborador_tutor', 'id_colaborador');
    }

    public function responsablesActividad(): HasMany
    {
        return $this->hasMany(ResponsableActividad::class, 'id_colaborador_responsable', 'id_colaborador');
    }

    public function casosSeguimiento(): HasMany
    {
        return $this->hasMany(CasoSeguimiento::class, 'id_colaborador_responsable', 'id_colaborador');
    }

    public function registrosRacion(): HasMany
    {
        return $this->hasMany(RegistroRacion::class, 'id_colaborador_responsable', 'id_colaborador');
    }

    public function evaluacionesIndividual(): HasMany
    {
        return $this->hasMany(EvaluacionIndividual::class, 'id_colaborador_tutor', 'id_colaborador');
    }
}
