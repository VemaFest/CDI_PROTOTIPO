<?php

namespace App\Models;

use Database\Factories\RevisionSeguimientoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (proxima_revision >= fecha_revision)
 */
class RevisionSeguimiento extends ModelBase
{
    /** @use HasFactory<RevisionSeguimientoFactory> */
    use HasFactory;

    protected $table = 'revision_seguimiento';

    protected $primaryKey = 'id_revision_seguimiento';

    protected $fillable = [
        'id_caso_seguimiento',
        'id_evidencia',
        'fecha_revision',
        'observaciones',
        'acuerdos',
        'resultado',
        'proxima_revision',
        'id_usuario_registro',
        'fecha_registro',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_revision' => 'date',
            'proxima_revision' => 'date',
            'fecha_registro' => 'datetime',
        ];
    }

    public function casoSeguimiento(): BelongsTo
    {
        return $this->belongsTo(CasoSeguimiento::class, 'id_caso_seguimiento', 'id_caso_seguimiento');
    }

    public function evidencia(): BelongsTo
    {
        return $this->belongsTo(EvidenciaSeguimiento::class, 'id_evidencia', 'id_evidencia_seguimiento');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }
}
