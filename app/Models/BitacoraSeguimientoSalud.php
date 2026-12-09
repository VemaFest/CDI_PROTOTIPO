<?php

namespace App\Models;

use Database\Factories\BitacoraSeguimientoSaludFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraSeguimientoSalud extends Model
{
    /** @use HasFactory<BitacoraSeguimientoSaludFactory> */
    use HasFactory;

    protected $table = 'bitacora_seguimiento_salud';

    protected $primaryKey = 'id_bitacora_seguimiento_salud';

    public $timestamps = false;

    protected $fillable = [
        'id_seguimiento',
        'id_estado_anterior',
        'id_estado_nuevo',
        'fecha_cambio',
        'id_usuario',
        'observaciones',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_cambio' => 'datetime',
        ];
    }

    public function seguimiento(): BelongsTo
    {
        return $this->belongsTo(SeguimientoSalud::class, 'id_seguimiento', 'id_seguimiento');
    }

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(EstadoSeguimientoSalud::class, 'id_estado_anterior', 'id_estado_seguimiento_salud');
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(EstadoSeguimientoSalud::class, 'id_estado_nuevo', 'id_estado_seguimiento_salud');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }
}
