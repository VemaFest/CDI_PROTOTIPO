<?php

namespace App\Models;

use Database\Factories\EstadoEntregaAyudaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoEntregaAyuda extends ModelBase
{
    /** @use HasFactory<EstadoEntregaAyudaFactory> */
    use HasFactory;

    protected $table = 'estado_entrega_ayuda';

    protected $primaryKey = 'id_estado_entrega_ayuda';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function entregasAyuda(): HasMany
    {
        return $this->hasMany(EntregaAyuda::class, 'id_estado_entrega_ayuda', 'id_estado_entrega_ayuda');
    }

    public function bitacorasEntregaAyudaComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraEntregaAyuda::class, 'id_estado_anterior', 'id_estado_entrega_ayuda');
    }

    public function bitacorasEntregaAyudaComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraEntregaAyuda::class, 'id_estado_nuevo', 'id_estado_entrega_ayuda');
    }
}
