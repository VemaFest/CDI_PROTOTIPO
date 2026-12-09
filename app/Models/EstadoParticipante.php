<?php

namespace App\Models;

use Database\Factories\EstadoParticipanteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoParticipante extends ModelBase
{
    /** @use HasFactory<EstadoParticipanteFactory> */
    use HasFactory;

    protected $table = 'estado_participante';

    protected $primaryKey = 'id_estado_participante';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function participantes(): HasMany
    {
        return $this->hasMany(Participante::class, 'id_estado_participante', 'id_estado_participante');
    }

    public function situacionesParticipante(): HasMany
    {
        return $this->hasMany(SituacionParticipante::class, 'id_estado_participante', 'id_estado_participante');
    }

    public function bitacorasSituacionParticipanteComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraSituacionParticipante::class, 'id_estado_anterior', 'id_estado_participante');
    }

    public function bitacorasSituacionParticipanteComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraSituacionParticipante::class, 'id_estado_nuevo', 'id_estado_participante');
    }

    public function bitacorasParticipanteComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraParticipante::class, 'id_estado_anterior', 'id_estado_participante');
    }

    public function bitacorasParticipanteComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraParticipante::class, 'id_estado_nuevo', 'id_estado_participante');
    }
}
