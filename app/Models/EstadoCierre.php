<?php

namespace App\Models;

use Database\Factories\EstadoCierreFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EstadoCierre extends Model
{
    /** @use HasFactory<EstadoCierreFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'estado_cierre';

    protected $primaryKey = 'id_estado_cierre';

    public $timestamps = false;

    protected $fillable = [
        'nombre_estado',
    ];

    public function reportesCierre(): HasMany
    {
        return $this->hasMany(ReporteCierre::class, 'id_estado_cierre', 'id_estado_cierre');
    }

    public function bitacorasCierreComoEstadoAnterior(): HasMany
    {
        return $this->hasMany(BitacoraCierre::class, 'id_estado_anterior', 'id_estado_cierre');
    }

    public function bitacorasCierreComoEstadoNuevo(): HasMany
    {
        return $this->hasMany(BitacoraCierre::class, 'id_estado_nuevo', 'id_estado_cierre');
    }
}
