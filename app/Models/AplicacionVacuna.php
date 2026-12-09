<?php

namespace App\Models;

use Database\Factories\AplicacionVacunaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (dosis IN ('1', '2', '3', 'R'))
 * - CREATE UNIQUE INDEX uq_aplicacion_vacuna_dosis ON salud.aplicacion_vacuna (id_participante, id_vacuna, dosis) WHERE dosis <> 'R'
 */
class AplicacionVacuna extends ModelBase
{
    /** @use HasFactory<AplicacionVacunaFactory> */
    use HasFactory;

    protected $table = 'aplicacion_vacuna';

    protected $primaryKey = 'id_aplicacion';

    protected $fillable = [
        'id_participante',
        'id_vacuna',
        'dosis',
        'fecha_aplicacion',
        'id_chequeo',
        'observaciones',
        'id_usuario_registro',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_aplicacion' => 'date',
        ];
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'id_participante', 'id_participante');
    }

    public function vacuna(): BelongsTo
    {
        return $this->belongsTo(Vacuna::class, 'id_vacuna', 'id_vacuna');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }

    public function chequeo(): BelongsTo
    {
        return $this->belongsTo(ChequeoMedico::class, 'id_chequeo', 'id_chequeo');
    }
}
