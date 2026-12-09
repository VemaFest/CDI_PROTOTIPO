<?php

namespace App\Models;

use Database\Factories\ConvocatoriaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (fecha_cierre >= fecha_apertura)
 * - CHECK (cupo_ingreso > 0)
 */
class Convocatoria extends ModelBase
{
    /** @use HasFactory<ConvocatoriaFactory> */
    use HasFactory;

    protected $table = 'convocatoria';

    protected $primaryKey = 'id_convocatoria';

    protected $fillable = [
        'id_periodo',
        'fecha_apertura',
        'fecha_cierre',
        'cupo_ingreso',
        'id_estado_convocatoria',
        'id_colaborador_apertura',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_apertura' => 'date',
            'fecha_cierre' => 'date',
            'cupo_ingreso' => 'integer',
        ];
    }

    public function periodo(): BelongsTo
    {
        return $this->belongsTo(Periodo::class, 'id_periodo', 'id_periodo');
    }

    public function estadoConvocatoria(): BelongsTo
    {
        return $this->belongsTo(EstadoConvocatoria::class, 'id_estado_convocatoria', 'id_estado_convocatoria');
    }

    public function colaboradorApertura(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_apertura', 'id_colaborador');
    }

    public function solicitudes(): HasMany
    {
        return $this->hasMany(Solicitud::class, 'id_convocatoria', 'id_convocatoria');
    }

    public function bitacorasConvocatoria(): HasMany
    {
        return $this->hasMany(BitacoraConvocatoria::class, 'id_convocatoria', 'id_convocatoria');
    }

    public function actividadesComunitaria(): HasMany
    {
        return $this->hasMany(ActividadComunitaria::class, 'id_convocatoria', 'id_convocatoria');
    }
}
