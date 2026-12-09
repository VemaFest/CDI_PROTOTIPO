<?php

namespace App\Models;

use Database\Factories\BitacoraFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (operacion IN ('INSERT', 'UPDATE', 'DELETE', 'BORRADO_LOGICO', 'RESTAURACION'))
 */
class Bitacora extends Model
{
    /** @use HasFactory<BitacoraFactory> */
    use HasFactory;

    protected $table = 'bitacora';

    protected $primaryKey = 'id_bitacora';

    public $timestamps = false;

    protected $fillable = [
        'tabla',
        'id_registro',
        'operacion',
        'datos_anteriores',
        'datos_nuevos',
        'id_usuario',
        'registrado_en',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'datos_anteriores' => 'array',
            'datos_nuevos' => 'array',
            'registrado_en' => 'datetime',
        ];
    }
}
