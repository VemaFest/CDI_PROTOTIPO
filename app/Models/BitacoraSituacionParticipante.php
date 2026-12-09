<?php

namespace App\Models;

use Database\Factories\BitacoraSituacionParticipanteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraSituacionParticipante extends Model
{
    /** @use HasFactory<BitacoraSituacionParticipanteFactory> */
    use HasFactory;

    protected $table = 'bitacora_situacion_participante';

    protected $primaryKey = 'id_bitacora_situacion_participante';

    public $timestamps = false;

    protected $fillable = [
        'id_situacion',
        'id_estado_anterior',
        'id_estado_nuevo',
        'fecha_cambio',
        'id_usuario',
        'observaciones',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_cambio' => 'datetime',
        ];
    }

    public function situacion(): BelongsTo
    {
        return $this->belongsTo(SituacionParticipante::class, 'id_situacion', 'id_situacion');
    }

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(EstadoParticipante::class, 'id_estado_anterior', 'id_estado_participante');
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(EstadoParticipante::class, 'id_estado_nuevo', 'id_estado_participante');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }
}
