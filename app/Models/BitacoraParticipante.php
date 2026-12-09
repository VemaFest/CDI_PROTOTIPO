<?php

namespace App\Models;

use Database\Factories\BitacoraParticipanteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraParticipante extends Model
{
    /** @use HasFactory<BitacoraParticipanteFactory> */
    use HasFactory;

    protected $table = 'bitacora_participante';

    protected $primaryKey = 'id_bitacora_participante';

    public $timestamps = false;

    protected $fillable = [
        'id_participante',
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

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'id_participante', 'id_participante');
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
