<?php

namespace App\Models;

use Database\Factories\SituacionParticipanteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SituacionParticipante extends ModelBase
{
    /** @use HasFactory<SituacionParticipanteFactory> */
    use HasFactory;

    protected $table = 'situacion_participante';

    protected $primaryKey = 'id_situacion';

    protected $fillable = [
        'id_participante',
        'id_periodo',
        'id_estado_participante',
        'fecha_efectiva',
        'id_usuario_responsable',
        'fecha_registro',
        'id_cuidador_solicitante',
        'motivo',
        'id_carta_despedida',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_efectiva' => 'date',
            'fecha_registro' => 'datetime',
        ];
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'id_participante', 'id_participante');
    }

    public function periodo(): BelongsTo
    {
        return $this->belongsTo(Periodo::class, 'id_periodo', 'id_periodo');
    }

    public function estadoParticipante(): BelongsTo
    {
        return $this->belongsTo(EstadoParticipante::class, 'id_estado_participante', 'id_estado_participante');
    }

    public function cuidadorSolicitante(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'id_cuidador_solicitante', 'id_persona');
    }

    public function usuarioResponsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_responsable', 'id_users');
    }

    public function cartaDespedida(): BelongsTo
    {
        return $this->belongsTo(Carta::class, 'id_carta_despedida', 'id_carta');
    }

    public function bitacorasSituacionParticipante(): HasMany
    {
        return $this->hasMany(BitacoraSituacionParticipante::class, 'id_situacion', 'id_situacion');
    }
}
