<?php

namespace App\Models;

use Database\Factories\ReporteCierreFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReporteCierre extends ModelBase
{
    /** @use HasFactory<ReporteCierreFactory> */
    use HasFactory;

    protected $table = 'reporte_cierre';

    protected $primaryKey = 'id_reporte_cierre';

    protected $fillable = [
        'id_cierre',
        'id_tipo_reporte',
        'id_estado_cierre',
    ];

    public function cierre(): BelongsTo
    {
        return $this->belongsTo(CierrePeriodo::class, 'id_cierre', 'id_cierre');
    }

    public function tipoReporte(): BelongsTo
    {
        return $this->belongsTo(TipoReporte::class, 'id_tipo_reporte', 'id_tipo_reporte');
    }

    public function estadoCierre(): BelongsTo
    {
        return $this->belongsTo(EstadoCierre::class, 'id_estado_cierre', 'id_estado_cierre');
    }

    public function bitacorasCierre(): HasMany
    {
        return $this->hasMany(BitacoraCierre::class, 'id_reporte_cierre', 'id_reporte_cierre');
    }

    public function entregasReporte(): HasMany
    {
        return $this->hasMany(EntregaReporte::class, 'id_reporte_cierre', 'id_reporte_cierre');
    }
}
