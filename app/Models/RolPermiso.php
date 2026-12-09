<?php

namespace App\Models;

use Database\Factories\RolPermisoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RolPermiso extends ModelBase
{
    /** @use HasFactory<RolPermisoFactory> */
    use HasFactory;

    protected $table = 'rol_permiso';

    protected $primaryKey = 'id_rol_permiso';

    protected $fillable = [
        'id_rol',
        'id_permiso',
    ];

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'id_rol', 'id_rol');
    }

    public function permiso(): BelongsTo
    {
        return $this->belongsTo(Permiso::class, 'id_permiso', 'id_permiso');
    }
}
