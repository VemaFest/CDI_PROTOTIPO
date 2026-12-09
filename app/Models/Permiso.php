<?php

namespace App\Models;

use Database\Factories\PermisoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (operacion IN ('CONSULTAR', 'REGISTRAR', 'MODIFICAR', 'REVISAR', 'APROBAR', 'IMPRIMIR', 'DESCARGAR'))
 */
class Permiso extends ModelBase
{
    /** @use HasFactory<PermisoFactory> */
    use HasFactory;

    protected $table = 'permiso';

    protected $primaryKey = 'id_permiso';

    protected $fillable = [
        'id_modulo',
        'operacion',
        'descripcion',
    ];

    public function modulo(): BelongsTo
    {
        return $this->belongsTo(Modulo::class, 'id_modulo', 'id_modulo');
    }

    public function rolesPermiso(): HasMany
    {
        return $this->hasMany(RolPermiso::class, 'id_permiso', 'id_permiso');
    }
}
