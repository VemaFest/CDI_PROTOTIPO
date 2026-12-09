<?php

namespace App\Models;

use Database\Factories\ExamenFisicoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamenFisico extends ModelBase
{
    /** @use HasFactory<ExamenFisicoFactory> */
    use HasFactory;

    protected $table = 'examen_fisico';

    protected $primaryKey = 'id_chequeo';

    public $incrementing = false;

    protected $fillable = [
        'id_chequeo',
        'edema',
        'ictericia',
        'letargo',
        'palidez',
        'problema_piel',
        'otra_apariencia',
        'cabeza',
        'torax',
        'abdomen',
        'genitourinario',
        'extremidad',
        'extremidades_superiores',
        'extremidades_inferiores',
        'salud_mental',
        'signos_abuso_negligencia',
        'explicacion_sistemas',
        'desarrollo_motor_grueso',
        'desarrollo_motor_fino',
        'desarrollo_lenguaje',
        'desarrollo_personal_social',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'edema' => 'boolean',
            'ictericia' => 'boolean',
            'letargo' => 'boolean',
            'palidez' => 'boolean',
            'problema_piel' => 'boolean',
        ];
    }

    public function chequeoMedico(): BelongsTo
    {
        return $this->belongsTo(ChequeoMedico::class, 'id_chequeo', 'id_chequeo');
    }
}
