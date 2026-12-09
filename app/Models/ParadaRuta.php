<?php

namespace App\Models;

use Database\Factories\ParadaRutaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (orden > 0)
 */
class ParadaRuta extends ModelBase
{
    /** @use HasFactory<ParadaRutaFactory> */
    use HasFactory;

    protected $table = 'parada_ruta';

    protected $primaryKey = 'id_parada';

    protected $fillable = [
        'id_ruta',
        'nombre',
        'orden',
        'activa',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'orden' => 'integer',
            'activa' => 'boolean',
        ];
    }

    public function ruta(): BelongsTo
    {
        return $this->belongsTo(Ruta::class, 'id_ruta', 'id_ruta');
    }

    public function eventosRecorrido(): HasMany
    {
        return $this->hasMany(EventoRecorrido::class, 'id_parada', 'id_parada');
    }
}
