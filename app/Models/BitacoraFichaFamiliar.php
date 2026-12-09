<?php

namespace App\Models;

use Database\Factories\BitacoraFichaFamiliarFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraFichaFamiliar extends Model
{
    /** @use HasFactory<BitacoraFichaFamiliarFactory> */
    use HasFactory;

    protected $table = 'bitacora_ficha_familiar';

    protected $primaryKey = 'id_bitacora_ficha_familiar';

    public $timestamps = false;

    protected $fillable = [
        'id_ficha',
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

    public function ficha(): BelongsTo
    {
        return $this->belongsTo(FichaFamiliar::class, 'id_ficha', 'id_ficha');
    }

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(EstadoFichaFamiliar::class, 'id_estado_anterior', 'id_estado_ficha_familiar');
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(EstadoFichaFamiliar::class, 'id_estado_nuevo', 'id_estado_ficha_familiar');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }
}
