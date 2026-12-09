<?php

namespace App\Models;

use Database\Factories\BitacoraEventoTramiteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraEventoTramite extends Model
{
    /** @use HasFactory<BitacoraEventoTramiteFactory> */
    use HasFactory;

    protected $table = 'bitacora_evento_tramite';

    protected $primaryKey = 'id_bitacora_evento_tramite';

    public $timestamps = false;

    protected $fillable = [
        'id_evento',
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

    public function evento(): BelongsTo
    {
        return $this->belongsTo(EventoTramite::class, 'id_evento', 'id_evento');
    }

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(EstadoDecisionReembolso::class, 'id_estado_anterior', 'id_estado_decision_reembolso');
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(EstadoDecisionReembolso::class, 'id_estado_nuevo', 'id_estado_decision_reembolso');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }
}
