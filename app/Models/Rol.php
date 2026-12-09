<?php

namespace App\Models;

use Database\Factories\RolFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rol extends ModelBase
{
    /** @use HasFactory<RolFactory> */
    use HasFactory;

    protected $table = 'rol';

    protected $primaryKey = 'id_rol';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'activo',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function rolesPermiso(): HasMany
    {
        return $this->hasMany(RolPermiso::class, 'id_rol', 'id_rol');
    }

    public function usuariosRol(): HasMany
    {
        return $this->hasMany(UsuarioRol::class, 'id_rol', 'id_rol');
    }
}
