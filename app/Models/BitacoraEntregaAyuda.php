<?php

namespace App\Models;

use Database\Factories\BitacoraEntregaAyudaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraEntregaAyuda extends Model
{
    /** @use HasFactory<BitacoraEntregaAyudaFactory> */
    use HasFactory;

    protected $table = 'bitacora_entrega_ayuda';

    protected $primaryKey = 'id_bitacora_entrega_ayuda';

    public $timestamps = false;

    protected $fillable = [
        'id_entrega',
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

    public function entrega(): BelongsTo
    {
        return $this->belongsTo(EntregaAyuda::class, 'id_entrega', 'id_entrega');
    }

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(EstadoEntregaAyuda::class, 'id_estado_anterior', 'id_estado_entrega_ayuda');
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(EstadoEntregaAyuda::class, 'id_estado_nuevo', 'id_estado_entrega_ayuda');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }
}
