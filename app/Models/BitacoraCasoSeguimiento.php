<?php

namespace App\Models;

use Database\Factories\BitacoraCasoSeguimientoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraCasoSeguimiento extends Model
{
    /** @use HasFactory<BitacoraCasoSeguimientoFactory> */
    use HasFactory;

    protected $table = 'bitacora_caso_seguimiento';

    protected $primaryKey = 'id_bitacora_caso_seguimiento';

    public $timestamps = false;

    protected $fillable = [
        'id_caso_seguimiento',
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

    public function casoSeguimiento(): BelongsTo
    {
        return $this->belongsTo(CasoSeguimiento::class, 'id_caso_seguimiento', 'id_caso_seguimiento');
    }

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(EstadoCasoSeguimiento::class, 'id_estado_anterior', 'id_estado_caso_seguimiento');
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(EstadoCasoSeguimiento::class, 'id_estado_nuevo', 'id_estado_caso_seguimiento');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }
}
