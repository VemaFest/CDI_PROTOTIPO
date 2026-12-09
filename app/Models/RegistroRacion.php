<?php

namespace App\Models;

use Database\Factories\RegistroRacionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (cantidad_prevista >= 0 AND cantidad_servida >= 0)
 */
class RegistroRacion extends ModelBase
{
    /** @use HasFactory<RegistroRacionFactory> */
    use HasFactory;

    protected $table = 'registro_racion';

    protected $primaryKey = 'id_registro';

    protected $fillable = [
        'id_sesion',
        'fecha_servicio',
        'cantidad_prevista',
        'cantidad_servida',
        'id_colaborador_responsable',
        'id_usuario_registro',
        'fecha_registro',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_servicio' => 'date',
            'cantidad_prevista' => 'integer',
            'cantidad_servida' => 'integer',
            'fecha_registro' => 'datetime',
        ];
    }

    public function sesion(): BelongsTo
    {
        return $this->belongsTo(Sesion::class, 'id_sesion', 'id_sesion');
    }

    public function colaboradorResponsable(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_responsable', 'id_colaborador');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }
}
