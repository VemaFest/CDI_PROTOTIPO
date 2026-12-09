<?php

namespace App\Models;

use Database\Factories\MetaIndicadorFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (meta_porcentaje BETWEEN 0 AND 100)
 */
class MetaIndicador extends ModelBase
{
    /** @use HasFactory<MetaIndicadorFactory> */
    use HasFactory;

    protected $table = 'meta_indicador';

    protected $primaryKey = 'id_meta';

    protected $fillable = [
        'id_indicador',
        'id_periodo',
        'meta_porcentaje',
        'id_usuario_registro',
        'fecha_registro',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'meta_porcentaje' => 'decimal:2',
            'fecha_registro' => 'datetime',
        ];
    }

    public function indicador(): BelongsTo
    {
        return $this->belongsTo(Indicador::class, 'id_indicador', 'id_indicador');
    }

    public function periodo(): BelongsTo
    {
        return $this->belongsTo(Periodo::class, 'id_periodo', 'id_periodo');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }

    public function evaluacionesIndividual(): HasMany
    {
        return $this->hasMany(EvaluacionIndividual::class, 'id_meta', 'id_meta');
    }
}
