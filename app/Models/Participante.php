<?php

namespace App\Models;

use Database\Factories\ParticipanteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participante extends ModelBase
{
    /** @use HasFactory<ParticipanteFactory> */
    use HasFactory;

    protected $table = 'participante';

    protected $primaryKey = 'id_participante';

    public $incrementing = false;

    protected $fillable = [
        'id_participante',
        'id_envio_ppi',
        'codigo_participante',
        'correlativo_matricula',
        'fecha_matricula',
        'id_estado_participante',
        'id_colaborador_matricula',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_matricula' => 'datetime',
        ];
    }

    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'id_participante', 'id_persona');
    }

    public function envioPpi(): BelongsTo
    {
        return $this->belongsTo(EnvioPpi::class, 'id_envio_ppi', 'id_envio');
    }

    public function estadoParticipante(): BelongsTo
    {
        return $this->belongsTo(EstadoParticipante::class, 'id_estado_participante', 'id_estado_participante');
    }

    public function colaboradorMatricula(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_matricula', 'id_colaborador');
    }

    public function asignaciones(): HasMany
    {
        return $this->hasMany(Asignacion::class, 'id_participante', 'id_participante');
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'id_participante', 'id_participante');
    }

    public function cartas(): HasMany
    {
        return $this->hasMany(Carta::class, 'id_participante', 'id_participante');
    }

    public function fichasFamiliar(): HasMany
    {
        return $this->hasMany(FichaFamiliar::class, 'id_participante', 'id_participante');
    }

    public function revisionesFamiliar(): HasMany
    {
        return $this->hasMany(RevisionFamiliar::class, 'id_participante', 'id_participante');
    }

    public function avisos(): HasMany
    {
        return $this->hasMany(Aviso::class, 'id_participante', 'id_participante');
    }

    public function participacionesActividad(): HasMany
    {
        return $this->hasMany(ParticipacionActividad::class, 'id_participante', 'id_participante');
    }

    public function casosSeguimiento(): HasMany
    {
        return $this->hasMany(CasoSeguimiento::class, 'id_participante', 'id_participante');
    }

    public function situacionesParticipante(): HasMany
    {
        return $this->hasMany(SituacionParticipante::class, 'id_participante', 'id_participante');
    }

    public function bitacorasParticipante(): HasMany
    {
        return $this->hasMany(BitacoraParticipante::class, 'id_participante', 'id_participante');
    }

    public function chequeosMedico(): HasMany
    {
        return $this->hasMany(ChequeoMedico::class, 'id_participante', 'id_participante');
    }

    public function aplicacionesVacuna(): HasMany
    {
        return $this->hasMany(AplicacionVacuna::class, 'id_participante', 'id_participante');
    }

    public function atenciones(): HasMany
    {
        return $this->hasMany(Atencion::class, 'id_participante', 'id_participante');
    }

    public function casosProteccion(): HasMany
    {
        return $this->hasMany(CasoProteccion::class, 'id_participante', 'id_participante');
    }

    public function solicitudesReembolso(): HasMany
    {
        return $this->hasMany(SolicitudReembolso::class, 'id_participante', 'id_participante');
    }

    public function entregasAyuda(): HasMany
    {
        return $this->hasMany(EntregaAyuda::class, 'id_participante', 'id_participante');
    }

    public function patrocinios(): HasMany
    {
        return $this->hasMany(Patrocinio::class, 'id_participante', 'id_participante');
    }

    public function regalos(): HasMany
    {
        return $this->hasMany(Regalo::class, 'id_participante', 'id_participante');
    }

    public function evaluacionesIndividual(): HasMany
    {
        return $this->hasMany(EvaluacionIndividual::class, 'id_participante', 'id_participante');
    }

    public function reconocimientos(): HasMany
    {
        return $this->hasMany(Reconocimiento::class, 'id_participante', 'id_participante');
    }
}
