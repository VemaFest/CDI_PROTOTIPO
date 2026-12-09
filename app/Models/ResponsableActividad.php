<?php

namespace App\Models;

use Database\Factories\ResponsableActividadFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResponsableActividad extends ModelBase
{
    /** @use HasFactory<ResponsableActividadFactory> */
    use HasFactory;

    protected $table = 'responsable_actividad';

    protected $primaryKey = 'id_responsable_actividad';

    protected $fillable = [
        'id_actividad',
        'id_colaborador_responsable',
    ];

    public function actividad(): BelongsTo
    {
        return $this->belongsTo(ActividadComunitaria::class, 'id_actividad', 'id_actividad');
    }

    public function colaboradorResponsable(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_responsable', 'id_colaborador');
    }
}
