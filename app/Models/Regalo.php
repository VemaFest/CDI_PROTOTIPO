<?php

namespace App\Models;

use Database\Factories\RegaloFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (fecha_entrega >= fecha_recepcion)
 * - CHECK ((fecha_entrega IS NULL) = (id_usuario_entrega IS NULL))
 */
class Regalo extends ModelBase
{
    /** @use HasFactory<RegaloFactory> */
    use HasFactory;

    protected $table = 'regalo';

    protected $primaryKey = 'id_regalo';

    protected $fillable = [
        'id_participante',
        'id_patrocinador',
        'fecha_recepcion',
        'fecha_entrega',
        'id_usuario_registro',
        'id_usuario_entrega',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_recepcion' => 'date',
            'fecha_entrega' => 'date',
        ];
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'id_participante', 'id_participante');
    }

    public function patrocinador(): BelongsTo
    {
        return $this->belongsTo(Patrocinador::class, 'id_patrocinador', 'id_patrocinador');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }

    public function usuarioEntrega(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_entrega', 'id_users');
    }

    public function evidenciaEntrega(): HasOne
    {
        return $this->hasOne(EvidenciaEntrega::class, 'id_regalo', 'id_regalo');
    }
}
