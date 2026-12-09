<?php

namespace App\Models;

use Database\Factories\EvaluacionIndividualFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluacionIndividual extends ModelBase
{
    /** @use HasFactory<EvaluacionIndividualFactory> */
    use HasFactory;

    protected $table = 'evaluacion_individual';

    protected $primaryKey = 'id_evaluacion';

    protected $fillable = [
        'id_participante',
        'id_meta',
        'fecha_evaluacion',
        'id_colaborador_tutor',
        'nombre_instrumento',
        'puntaje',
        'logro_objetivo',
        'ruta_evaluacion',
        'id_usuario_registro',
        'fecha_registro',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_evaluacion' => 'date',
            'puntaje' => 'decimal:2',
            'logro_objetivo' => 'boolean',
            'fecha_registro' => 'datetime',
        ];
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'id_participante', 'id_participante');
    }

    public function meta(): BelongsTo
    {
        return $this->belongsTo(MetaIndicador::class, 'id_meta', 'id_meta');
    }

    public function colaboradorTutor(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_tutor', 'id_colaborador');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }
}
