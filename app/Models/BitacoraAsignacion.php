<?php

namespace App\Models;

use Database\Factories\BitacoraAsignacionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraAsignacion extends Model
{
    /** @use HasFactory<BitacoraAsignacionFactory> */
    use HasFactory;

    protected $table = 'bitacora_asignacion';

    protected $primaryKey = 'id_bitacora_asignacion';

    public $timestamps = false;

    protected $fillable = [
        'id_asignacion',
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

    public function asignacion(): BelongsTo
    {
        return $this->belongsTo(Asignacion::class, 'id_asignacion', 'id_asignacion');
    }

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(EstadoAsignacion::class, 'id_estado_anterior', 'id_estado_asignacion');
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(EstadoAsignacion::class, 'id_estado_nuevo', 'id_estado_asignacion');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }
}
