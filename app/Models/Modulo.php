<?php

namespace App\Models;

use Database\Factories\ModuloFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (proceso BETWEEN 1 AND 20)
 */
class Modulo extends ModelBase
{
    /** @use HasFactory<ModuloFactory> */
    use HasFactory;

    protected $table = 'modulo';

    protected $primaryKey = 'id_modulo';

    protected $fillable = [
        'codigo',
        'nombre',
        'proceso',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'proceso' => 'integer',
        ];
    }

    public function permisos(): HasMany
    {
        return $this->hasMany(Permiso::class, 'id_modulo', 'id_modulo');
    }
}
