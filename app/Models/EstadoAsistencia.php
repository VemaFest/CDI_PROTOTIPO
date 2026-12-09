<?php

namespace App\Models;

use Database\Factories\EstadoAsistenciaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoAsistencia extends ModelBase
{
    /** @use HasFactory<EstadoAsistenciaFactory> */
    use HasFactory;

    protected $table = 'estado_asistencia';

    protected $primaryKey = 'id_estado_asistencia';

    protected $fillable = [
        'codigo',
        'nombre',
    ];

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'id_estado_asistencia', 'id_estado_asistencia');
    }

    public function bitacorasAsistenciaComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraAsistencia::class, 'id_estado_anterior', 'id_estado_asistencia');
    }

    public function bitacorasAsistenciaComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraAsistencia::class, 'id_estado_nuevo', 'id_estado_asistencia');
    }
}
