<?php

namespace App\Models;

use Database\Factories\BitacoraAvisoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraAviso extends Model
{
    /** @use HasFactory<BitacoraAvisoFactory> */
    use HasFactory;

    protected $table = 'bitacora_aviso';

    protected $primaryKey = 'id_bitacora_aviso';

    public $timestamps = false;

    protected $fillable = [
        'id_aviso',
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

    public function aviso(): BelongsTo
    {
        return $this->belongsTo(Aviso::class, 'id_aviso', 'id_aviso');
    }

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(EstadoAviso::class, 'id_estado_anterior', 'id_estado_aviso');
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(EstadoAviso::class, 'id_estado_nuevo', 'id_estado_aviso');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }
}
