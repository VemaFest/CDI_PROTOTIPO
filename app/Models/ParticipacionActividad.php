<?php

namespace App\Models;

use Database\Factories\ParticipacionActividadFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (firma_verificada = (fecha_verificacion IS NOT NULL))
 */
class ParticipacionActividad extends ModelBase
{
    /** @use HasFactory<ParticipacionActividadFactory> */
    use HasFactory;

    protected $table = 'participacion_actividad';

    protected $primaryKey = 'id_participacion';

    protected $fillable = [
        'id_actividad',
        'id_participante',
        'firma_verificada',
        'fecha_verificacion',
        'id_usuario_registro',
        'fecha_registro',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'firma_verificada' => 'boolean',
            'fecha_verificacion' => 'datetime',
            'fecha_registro' => 'datetime',
        ];
    }

    public function actividad(): BelongsTo
    {
        return $this->belongsTo(ActividadComunitaria::class, 'id_actividad', 'id_actividad');
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'id_participante', 'id_participante');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }
}
