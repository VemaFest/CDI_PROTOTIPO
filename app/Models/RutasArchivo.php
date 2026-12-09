<?php

namespace App\Models;

use Database\Factories\RutasArchivoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK ((foto_participante IS NULL) = (carga_foto_participante_en IS NULL) AND btrim(foto_participante) <> '')
 * - CHECK ((archivo_ppi IS NULL) = (carga_archivo_ppi_en IS NULL) AND btrim(archivo_ppi) <> '')
 * - CHECK ((foto_vivienda IS NULL) = (carga_foto_vivienda_en IS NULL) AND btrim(foto_vivienda) <> '')
 */
class RutasArchivo extends ModelBase
{
    /** @use HasFactory<RutasArchivoFactory> */
    use HasFactory;

    protected $table = 'rutas_archivo';

    protected $primaryKey = 'id_solicitud';

    public $incrementing = false;

    protected $fillable = [
        'id_solicitud',
        'foto_participante',
        'archivo_ppi',
        'foto_vivienda',
        'carga_foto_participante_en',
        'carga_archivo_ppi_en',
        'carga_foto_vivienda_en',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'carga_foto_participante_en' => 'datetime',
            'carga_archivo_ppi_en' => 'datetime',
            'carga_foto_vivienda_en' => 'datetime',
        ];
    }

    public function entrevista(): BelongsTo
    {
        return $this->belongsTo(Entrevista::class, 'id_solicitud', 'id_solicitud');
    }
}
