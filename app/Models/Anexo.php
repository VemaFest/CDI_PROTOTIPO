<?php

namespace App\Models;

use Database\Factories\AnexoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (btrim(ruta_archivo) <> '')
 */
class Anexo extends ModelBase
{
    /** @use HasFactory<AnexoFactory> */
    use HasFactory;

    protected $table = 'anexo';

    protected $primaryKey = 'id_anexo';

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

    public function entrevista(): HasOne
    {
        return $this->hasOne(Entrevista::class, 'id_anexo', 'id_anexo');
    }
}
