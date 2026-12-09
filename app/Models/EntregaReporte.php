<?php

namespace App\Models;

use Database\Factories\EntregaReporteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (version > 0)
 */
class EntregaReporte extends ModelBase
{
    /** @use HasFactory<EntregaReporteFactory> */
    use HasFactory;

    protected $table = 'entrega_reporte';

    protected $primaryKey = 'id_entrega_reporte';

    protected $fillable = [
        'id_reporte_cierre',
        'version',
        'ruta_archivo',
        'fecha_entrega',
        'id_usuario_entrega',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'fecha_entrega' => 'datetime',
        ];
    }

    public function reporteCierre(): BelongsTo
    {
        return $this->belongsTo(ReporteCierre::class, 'id_reporte_cierre', 'id_reporte_cierre');
    }

    public function usuarioEntrega(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_entrega', 'id_users');
    }
}
