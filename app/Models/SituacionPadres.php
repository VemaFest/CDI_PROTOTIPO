<?php

namespace App\Models;

use Database\Factories\SituacionPadresFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (causa_muerte IS NULL OR padre_vivo IS FALSE OR madre_viva IS FALSE)
 */
class SituacionPadres extends ModelBase
{
    /** @use HasFactory<SituacionPadresFactory> */
    use HasFactory;

    protected $table = 'situacion_padres';

    protected $primaryKey = 'id_ficha';

    public $incrementing = false;

    protected $fillable = [
        'id_ficha',
        'padres_juntos',
        'padre_vive_con_beneficiario',
        'madre_vive_con_beneficiario',
        'padre_vivo',
        'madre_viva',
        'causa_muerte',
        'labor_padre_cuidador',
        'labor_madre_cuidadora',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'padres_juntos' => 'boolean',
            'padre_vive_con_beneficiario' => 'boolean',
            'madre_vive_con_beneficiario' => 'boolean',
            'padre_vivo' => 'boolean',
            'madre_viva' => 'boolean',
        ];
    }

    public function fichaFamiliar(): BelongsTo
    {
        return $this->belongsTo(FichaFamiliar::class, 'id_ficha', 'id_ficha');
    }
}
