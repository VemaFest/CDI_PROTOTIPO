<?php

namespace App\Models;

use Database\Factories\EstadoConvocatoriaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoConvocatoria extends ModelBase
{
    /** @use HasFactory<EstadoConvocatoriaFactory> */
    use HasFactory;

    protected $table = 'estado_convocatoria';

    protected $primaryKey = 'id_estado_convocatoria';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function convocatorias(): HasMany
    {
        return $this->hasMany(Convocatoria::class, 'id_estado_convocatoria', 'id_estado_convocatoria');
    }

    public function bitacorasConvocatoriaComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraConvocatoria::class, 'id_estado_anterior', 'id_estado_convocatoria');
    }

    public function bitacorasConvocatoriaComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraConvocatoria::class, 'id_estado_nuevo', 'id_estado_convocatoria');
    }
}
