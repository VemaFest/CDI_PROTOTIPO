<?php

namespace App\Models;

use Database\Factories\InteresTareaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (categoria IN ('ACTIVIDAD_FAVORITA', 'COSA_QUE_LE_GUSTA', 'TAREA'))
 */
class InteresTarea extends ModelBase
{
    /** @use HasFactory<InteresTareaFactory> */
    use HasFactory;

    protected $table = 'interes_tarea';

    protected $primaryKey = 'id_interes';

    protected $fillable = [
        'id_ficha',
        'categoria',
        'descripcion',
    ];

    public function ficha(): BelongsTo
    {
        return $this->belongsTo(FichaFamiliar::class, 'id_ficha', 'id_ficha');
    }
}
