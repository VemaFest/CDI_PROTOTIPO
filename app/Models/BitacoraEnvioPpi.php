<?php

namespace App\Models;

use Database\Factories\BitacoraEnvioPpiFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraEnvioPpi extends Model
{
    /** @use HasFactory<BitacoraEnvioPpiFactory> */
    use HasFactory;

    protected $table = 'bitacora_envio_ppi';

    protected $primaryKey = 'id_bitacora_envio_ppi';

    public $timestamps = false;

    protected $fillable = [
        'id_envio',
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

    public function envio(): BelongsTo
    {
        return $this->belongsTo(EnvioPpi::class, 'id_envio', 'id_envio');
    }

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(EstadoEnvioPpi::class, 'id_estado_anterior', 'id_estado_envio_ppi');
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(EstadoEnvioPpi::class, 'id_estado_nuevo', 'id_estado_envio_ppi');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }
}
