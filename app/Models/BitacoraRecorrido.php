<?php

namespace App\Models;

use Database\Factories\BitacoraRecorridoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraRecorrido extends Model
{
    /** @use HasFactory<BitacoraRecorridoFactory> */
    use HasFactory;

    protected $table = 'bitacora_recorrido';

    protected $primaryKey = 'id_bitacora_recorrido';

    public $timestamps = false;

    protected $fillable = [
        'id_recorrido',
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

    public function recorrido(): BelongsTo
    {
        return $this->belongsTo(Recorrido::class, 'id_recorrido', 'id_recorrido');
    }

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(EstadoRecorrido::class, 'id_estado_anterior', 'id_estado_recorrido');
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(EstadoRecorrido::class, 'id_estado_nuevo', 'id_estado_recorrido');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }
}
