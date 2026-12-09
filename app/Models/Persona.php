<?php

namespace App\Models;

use Database\Factories\PersonaFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (dni ~ '^[0-9]{13}$')
 * - CHECK (btrim(primer_nombre) <> '' AND btrim(primer_apellido) <> '')
 */
class Persona extends ModelBase
{
    /** @use HasFactory<PersonaFactory> */
    use HasFactory;

    protected $table = 'persona';

    protected $primaryKey = 'id_persona';

    protected $fillable = [
        'dni',
        'primer_nombre',
        'segundo_nombre',
        'primer_apellido',
        'segundo_apellido',
        'fecha_nacimiento',
        'id_sexo',
        'telefono',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
        ];
    }

    public function sexo(): BelongsTo
    {
        return $this->belongsTo(Sexo::class, 'id_sexo', 'id_sexo');
    }

    public function vinculosFamiliarComoCandidato(): HasMany
    {
        return $this->hasMany(VinculoFamiliar::class, 'id_candidato', 'id_persona');
    }

    public function vinculosFamiliarComoCuidador(): HasMany
    {
        return $this->hasMany(VinculoFamiliar::class, 'id_cuidador', 'id_persona');
    }

    public function colaborador(): HasOne
    {
        return $this->hasOne(Colaborador::class, 'id_colaborador', 'id_persona');
    }

    public function solicitudes(): HasMany
    {
        return $this->hasMany(Solicitud::class, 'id_candidato', 'id_persona');
    }

    public function participante(): HasOne
    {
        return $this->hasOne(Participante::class, 'id_participante', 'id_persona');
    }

    public function entrevistas(): HasMany
    {
        return $this->hasMany(Entrevista::class, 'id_cuidador_informante', 'id_persona');
    }

    public function situacionesParticipante(): HasMany
    {
        return $this->hasMany(SituacionParticipante::class, 'id_cuidador_solicitante', 'id_persona');
    }

    public function solicitudesReembolso(): HasMany
    {
        return $this->hasMany(SolicitudReembolso::class, 'id_cuidador_solicitante', 'id_persona');
    }

    public function entregasCheque(): HasMany
    {
        return $this->hasMany(EntregaCheque::class, 'id_cuidador_receptor', 'id_persona');
    }

    protected function nombreCompleto(): Attribute
    {
        return Attribute::get(fn (): string => implode(' ', array_filter([$this->primer_nombre, $this->segundo_nombre, $this->primer_apellido, $this->segundo_apellido])));
    }
}
