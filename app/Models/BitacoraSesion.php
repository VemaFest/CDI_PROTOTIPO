<?php

namespace App\Models;

use Database\Factories\BitacoraSesionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraSesion extends Model
{
    /** @use HasFactory<BitacoraSesionFactory> */
    use HasFactory;

    protected $table = 'bitacora_sesion';

    protected $primaryKey = 'id_bitacora_sesion';

    public $timestamps = false;

    protected $fillable = [
        'id_sesion',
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

    public function sesion(): BelongsTo
    {
        return $this->belongsTo(Sesion::class, 'id_sesion', 'id_sesion');
    }

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(EstadoSesion::class, 'id_estado_anterior', 'id_estado_sesion');
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(EstadoSesion::class, 'id_estado_nuevo', 'id_estado_sesion');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }
}
