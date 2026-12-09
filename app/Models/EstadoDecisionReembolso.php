<?php

namespace App\Models;

use Database\Factories\EstadoDecisionReembolsoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoDecisionReembolso extends ModelBase
{
    /** @use HasFactory<EstadoDecisionReembolsoFactory> */
    use HasFactory;

    protected $table = 'estado_decision_reembolso';

    protected $primaryKey = 'id_estado_decision_reembolso';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function eventosTramite(): HasMany
    {
        return $this->hasMany(EventoTramite::class, 'id_estado_decision_reembolso', 'id_estado_decision_reembolso');
    }

    public function bitacorasEventoTramiteComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraEventoTramite::class, 'id_estado_anterior', 'id_estado_decision_reembolso');
    }

    public function bitacorasEventoTramiteComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraEventoTramite::class, 'id_estado_nuevo', 'id_estado_decision_reembolso');
    }
}
