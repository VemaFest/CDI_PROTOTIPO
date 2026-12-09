<?php

namespace App\Models;

use Database\Factories\EntrevistaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Entrevista extends ModelBase
{
    /** @use HasFactory<EntrevistaFactory> */
    use HasFactory;

    protected $table = 'entrevista';

    protected $primaryKey = 'id_solicitud';

    public $incrementing = false;

    protected $fillable = [
        'id_solicitud',
        'id_anexo',
        'fecha_entrevista',
        'id_cuidador_informante',
        'id_colaborador_entrevistador',
        'version_formulario',
        'observaciones',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_entrevista' => 'datetime',
        ];
    }

    public function solicitud(): BelongsTo
    {
        return $this->belongsTo(Solicitud::class, 'id_solicitud', 'id_solicitud');
    }

    public function anexo(): BelongsTo
    {
        return $this->belongsTo(Anexo::class, 'id_anexo', 'id_anexo');
    }

    public function cuidadorInformante(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'id_cuidador_informante', 'id_persona');
    }

    public function colaboradorEntrevistador(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_entrevistador', 'id_colaborador');
    }

    public function rutasArchivo(): HasOne
    {
        return $this->hasOne(RutasArchivo::class, 'id_solicitud', 'id_solicitud');
    }
}
