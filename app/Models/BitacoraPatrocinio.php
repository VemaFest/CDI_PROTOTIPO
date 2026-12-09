<?php

namespace App\Models;

use Database\Factories\BitacoraPatrocinioFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraPatrocinio extends Model
{
    /** @use HasFactory<BitacoraPatrocinioFactory> */
    use HasFactory;

    protected $table = 'bitacora_patrocinio';

    protected $primaryKey = 'id_bitacora_patrocinio';

    public $timestamps = false;

    protected $fillable = [
        'id_patrocinio',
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

    public function patrocinio(): BelongsTo
    {
        return $this->belongsTo(Patrocinio::class, 'id_patrocinio', 'id_patrocinio');
    }

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(EstadoPatrocinio::class, 'id_estado_anterior', 'id_estado_patrocinio');
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(EstadoPatrocinio::class, 'id_estado_nuevo', 'id_estado_patrocinio');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }
}
