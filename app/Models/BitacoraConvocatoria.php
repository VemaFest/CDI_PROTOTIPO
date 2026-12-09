<?php

namespace App\Models;

use Database\Factories\BitacoraConvocatoriaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraConvocatoria extends Model
{
    /** @use HasFactory<BitacoraConvocatoriaFactory> */
    use HasFactory;

    protected $table = 'bitacora_convocatoria';

    protected $primaryKey = 'id_bitacora_convocatoria';

    public $timestamps = false;

    protected $fillable = [
        'id_convocatoria',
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

    public function convocatoria(): BelongsTo
    {
        return $this->belongsTo(Convocatoria::class, 'id_convocatoria', 'id_convocatoria');
    }

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(EstadoConvocatoria::class, 'id_estado_anterior', 'id_estado_convocatoria');
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(EstadoConvocatoria::class, 'id_estado_nuevo', 'id_estado_convocatoria');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }
}
