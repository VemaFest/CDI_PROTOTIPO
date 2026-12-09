<?php

namespace App\Models;

use Database\Factories\EventoRecorridoFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (tipo IN ('INICIO', 'PARADA', 'FIN'))
 * - CHECK ((tipo = 'PARADA') = (id_parada IS NOT NULL))
 * - CREATE UNIQUE INDEX uq_evento_recorrido_extremo ON participantes.evento_recorrido (id_recorrido, tipo) WHERE tipo IN ('INICIO', 'FIN')
 */
class EventoRecorrido extends ModelBase
{
    /** @use HasFactory<EventoRecorridoFactory> */
    use HasFactory, HasUuids;

    protected $table = 'evento_recorrido';

    protected $primaryKey = 'id_evento';

    protected $fillable = [
        'id_evento',
        'id_recorrido',
        'tipo',
        'id_parada',
        'id_colaborador_tutor',
        'capturado_en',
        'recibido_en',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'capturado_en' => 'datetime',
            'recibido_en' => 'datetime',
        ];
    }

    public function recorrido(): BelongsTo
    {
        return $this->belongsTo(Recorrido::class, 'id_recorrido', 'id_recorrido');
    }

    public function parada(): BelongsTo
    {
        return $this->belongsTo(ParadaRuta::class, 'id_parada', 'id_parada');
    }

    public function colaboradorTutor(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_tutor', 'id_colaborador');
    }
}
