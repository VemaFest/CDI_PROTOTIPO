<?php

namespace App\Models;

use Database\Factories\RecorridoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (sentido IN ('IDA', 'REGRESO'))
 */
class Recorrido extends ModelBase
{
    /** @use HasFactory<RecorridoFactory> */
    use HasFactory;

    protected $table = 'recorrido';

    protected $primaryKey = 'id_recorrido';

    protected $fillable = [
        'id_ruta',
        'fecha',
        'sentido',
        'id_colaborador_conductor',
        'id_colaborador_tutor',
        'id_estado_recorrido',
        'id_usuario_registro',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }

    public function ruta(): BelongsTo
    {
        return $this->belongsTo(Ruta::class, 'id_ruta', 'id_ruta');
    }

    public function estadoRecorrido(): BelongsTo
    {
        return $this->belongsTo(EstadoRecorrido::class, 'id_estado_recorrido', 'id_estado_recorrido');
    }

    public function colaboradorConductor(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_conductor', 'id_colaborador');
    }

    public function colaboradorTutor(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_tutor', 'id_colaborador');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }

    public function eventosRecorrido(): HasMany
    {
        return $this->hasMany(EventoRecorrido::class, 'id_recorrido', 'id_recorrido');
    }

    public function bitacorasRecorrido(): HasMany
    {
        return $this->hasMany(BitacoraRecorrido::class, 'id_recorrido', 'id_recorrido');
    }
}
