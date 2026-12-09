<?php

namespace App\Models;

use Database\Factories\EvidenciaSeguimientoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class EvidenciaSeguimiento extends ModelBase
{
    /** @use HasFactory<EvidenciaSeguimientoFactory> */
    use HasFactory;

    protected $table = 'evidencia_seguimiento';

    protected $primaryKey = 'id_evidencia_seguimiento';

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

    public function revisionSeguimiento(): HasOne
    {
        return $this->hasOne(RevisionSeguimiento::class, 'id_evidencia', 'id_evidencia_seguimiento');
    }
}
