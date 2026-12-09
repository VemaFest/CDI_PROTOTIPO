<?php

namespace App\Models;

use Database\Factories\AdjuntoSaludFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (num_nonnulls(id_chequeo, id_prueba, id_atencion, id_caso) = 1)
 */
class AdjuntoSalud extends ModelBase
{
    /** @use HasFactory<AdjuntoSaludFactory> */
    use HasFactory;

    protected $table = 'adjunto_salud';

    protected $primaryKey = 'id_adjunto';

    protected $fillable = [
        'id_chequeo',
        'id_prueba',
        'id_atencion',
        'id_caso',
        'nombre',
        'ruta_archivo',
        'fecha_carga',
        'id_usuario_carga',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_carga' => 'datetime',
        ];
    }

    public function chequeo(): BelongsTo
    {
        return $this->belongsTo(ChequeoMedico::class, 'id_chequeo', 'id_chequeo');
    }

    public function prueba(): BelongsTo
    {
        return $this->belongsTo(PruebaLaboratorio::class, 'id_prueba', 'id_prueba');
    }

    public function atencion(): BelongsTo
    {
        return $this->belongsTo(Atencion::class, 'id_atencion', 'id_atencion');
    }

    public function caso(): BelongsTo
    {
        return $this->belongsTo(CasoProteccion::class, 'id_caso', 'id_caso');
    }

    public function usuarioCarga(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_carga', 'id_users');
    }
}
