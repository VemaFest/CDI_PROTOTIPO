<?php

namespace App\Models;

use Database\Factories\EstadoRecorridoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoRecorrido extends ModelBase
{
    /** @use HasFactory<EstadoRecorridoFactory> */
    use HasFactory;

    protected $table = 'estado_recorrido';

    protected $primaryKey = 'id_estado_recorrido';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function recorridos(): HasMany
    {
        return $this->hasMany(Recorrido::class, 'id_estado_recorrido', 'id_estado_recorrido');
    }

    public function bitacorasRecorridoComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraRecorrido::class, 'id_estado_anterior', 'id_estado_recorrido');
    }

    public function bitacorasRecorridoComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraRecorrido::class, 'id_estado_nuevo', 'id_estado_recorrido');
    }
}
