<?php

namespace App\Models;

use Database\Factories\SeguimientoSaludFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (num_nonnulls(id_chequeo, id_atencion, id_caso) = 1)
 * - CHECK (fecha_cierre >= fecha_referencia)
 * - CHECK (proxima_revision >= fecha_referencia)
 */
class SeguimientoSalud extends ModelBase
{
    /** @use HasFactory<SeguimientoSaludFactory> */
    use HasFactory;

    protected $table = 'seguimiento_salud';

    protected $primaryKey = 'id_seguimiento';

    protected $fillable = [
        'id_chequeo',
        'id_atencion',
        'id_caso',
        'fecha_referencia',
        'motivo',
        'destino_referencia',
        'proxima_revision',
        'id_estado_seguimiento_salud',
        'resultado',
        'fecha_cierre',
        'id_usuario_responsable',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_referencia' => 'date',
            'proxima_revision' => 'date',
            'fecha_cierre' => 'date',
        ];
    }

    public function chequeo(): BelongsTo
    {
        return $this->belongsTo(ChequeoMedico::class, 'id_chequeo', 'id_chequeo');
    }

    public function atencion(): BelongsTo
    {
        return $this->belongsTo(Atencion::class, 'id_atencion', 'id_atencion');
    }

    public function caso(): BelongsTo
    {
        return $this->belongsTo(CasoProteccion::class, 'id_caso', 'id_caso');
    }

    public function estadoSeguimientoSalud(): BelongsTo
    {
        return $this->belongsTo(EstadoSeguimientoSalud::class, 'id_estado_seguimiento_salud', 'id_estado_seguimiento_salud');
    }

    public function usuarioResponsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_responsable', 'id_users');
    }

    public function evolucionesSeguimiento(): HasMany
    {
        return $this->hasMany(EvolucionSeguimiento::class, 'id_seguimiento', 'id_seguimiento');
    }

    public function bitacorasSeguimientoSalud(): HasMany
    {
        return $this->hasMany(BitacoraSeguimientoSalud::class, 'id_seguimiento', 'id_seguimiento');
    }
}
