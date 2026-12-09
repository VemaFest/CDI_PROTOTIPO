<?php

namespace App\Models;

use Database\Factories\BitacoraCasoProteccionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraCasoProteccion extends Model
{
    /** @use HasFactory<BitacoraCasoProteccionFactory> */
    use HasFactory;

    protected $table = 'bitacora_caso_proteccion';

    protected $primaryKey = 'id_bitacora_caso_proteccion';

    public $timestamps = false;

    protected $fillable = [
        'id_caso',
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

    public function caso(): BelongsTo
    {
        return $this->belongsTo(CasoProteccion::class, 'id_caso', 'id_caso');
    }

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(EstadoCasoProteccion::class, 'id_estado_anterior', 'id_estado_caso_proteccion');
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(EstadoCasoProteccion::class, 'id_estado_nuevo', 'id_estado_caso_proteccion');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }
}
