<?php

namespace App\Models;

use Database\Factories\BitacoraCierreFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (id_estado_anterior IS DISTINCT FROM id_estado_nuevo)
 */
class BitacoraCierre extends Model
{
    /** @use HasFactory<BitacoraCierreFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'bitacora_cierre';

    protected $primaryKey = 'id_bitacora_cierre';

    public $timestamps = false;

    protected $fillable = [
        'id_cierre',
        'id_reporte_cierre',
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

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(EstadoCierre::class, 'id_estado_anterior', 'id_estado_cierre');
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(EstadoCierre::class, 'id_estado_nuevo', 'id_estado_cierre');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }

    public function reporteCierre(): BelongsTo
    {
        return $this->belongsTo(ReporteCierre::class, 'id_reporte_cierre', 'id_reporte_cierre');
    }

    public function cierre(): BelongsTo
    {
        return $this->belongsTo(CierrePeriodo::class, 'id_cierre', 'id_cierre');
    }
}
