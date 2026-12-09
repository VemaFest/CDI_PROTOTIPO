<?php

namespace App\Models;

use Database\Factories\BitacoraEstadoBooleanoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraEstadoBooleano extends Model
{
    /** @use HasFactory<BitacoraEstadoBooleanoFactory> */
    use HasFactory;

    protected $table = 'bitacora_estado_booleano';

    protected $primaryKey = 'id_bitacora_estado_booleano';

    public $timestamps = false;

    protected $fillable = [
        'tabla',
        'id_registro',
        'estado_anterior',
        'estado_nuevo',
        'fecha_cambio',
        'id_usuario',
        'observaciones',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'estado_anterior' => 'boolean',
            'estado_nuevo' => 'boolean',
            'fecha_cambio' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }
}
