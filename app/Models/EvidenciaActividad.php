<?php

namespace App\Models;

use Database\Factories\EvidenciaActividadFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class EvidenciaActividad extends ModelBase
{
    /** @use HasFactory<EvidenciaActividadFactory> */
    use HasFactory;

    protected $table = 'evidencia_actividad';

    protected $primaryKey = 'id_evidencia';

    protected $fillable = [
        'nombre',
        'ruta_archivo',
        'fecha_carga',
        'id_usuario_carga',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_carga' => 'datetime',
        ];
    }

    public function usuarioCarga(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_carga', 'id_users');
    }

    public function actividadComunitaria(): HasOne
    {
        return $this->hasOne(ActividadComunitaria::class, 'id_evidencia', 'id_evidencia');
    }
}
