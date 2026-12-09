<?php

namespace App\Models;

use Database\Factories\UsuarioRolFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK ((revocado_en IS NULL) = (id_usuario_revoca IS NULL))
 * - CHECK (revocado_en >= asignado_en)
 * - CREATE UNIQUE INDEX uq_usuario_rol_vigente ON seguridad.usuario_rol (id_usuario, id_rol) WHERE revocado_en IS NULL AND deleted_at IS NULL
 */
class UsuarioRol extends ModelBase
{
    /** @use HasFactory<UsuarioRolFactory> */
    use HasFactory;

    protected $table = 'usuario_rol';

    protected $primaryKey = 'id_usuario_rol';

    protected $fillable = [
        'id_usuario',
        'id_rol',
        'asignado_en',
        'id_usuario_asigna',
        'revocado_en',
        'id_usuario_revoca',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'asignado_en' => 'datetime',
            'revocado_en' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'id_rol', 'id_rol');
    }

    public function usuarioAsigna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_asigna', 'id_users');
    }

    public function usuarioRevoca(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_revoca', 'id_users');
    }
}
