<?php

namespace App\Models;

use Database\Factories\MovimientoCartaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (etapa IN ('RECIBIDA', 'PREPARADA', 'ENVIADA', 'ENTREGADA'))
 */
class MovimientoCarta extends ModelBase
{
    /** @use HasFactory<MovimientoCartaFactory> */
    use HasFactory;

    protected $table = 'movimiento_carta';

    protected $primaryKey = 'id_movimiento';

    protected $fillable = [
        'id_carta',
        'etapa',
        'fecha_movimiento',
        'id_usuario_registro',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_movimiento' => 'date',
        ];
    }

    public function carta(): BelongsTo
    {
        return $this->belongsTo(Carta::class, 'id_carta', 'id_carta');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }
}
