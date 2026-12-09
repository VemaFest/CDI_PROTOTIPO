<?php

namespace App\Models;

use Database\Factories\EvolucionSeguimientoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvolucionSeguimiento extends ModelBase
{
    /** @use HasFactory<EvolucionSeguimientoFactory> */
    use HasFactory;

    protected $table = 'evolucion_seguimiento';

    protected $primaryKey = 'id_evolucion';

    protected $fillable = [
        'id_seguimiento',
        'fecha_evolucion',
        'observacion',
        'id_usuario_registro',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_evolucion' => 'date',
        ];
    }

    public function seguimiento(): BelongsTo
    {
        return $this->belongsTo(SeguimientoSalud::class, 'id_seguimiento', 'id_seguimiento');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }
}
