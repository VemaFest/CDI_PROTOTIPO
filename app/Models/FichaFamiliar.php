<?php

namespace App\Models;

use Database\Factories\FichaFamiliarFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (peso_kg > 0)
 * - CHECK (talla_cm > 0)
 */
class FichaFamiliar extends ModelBase
{
    /** @use HasFactory<FichaFamiliarFactory> */
    use HasFactory;

    protected $table = 'ficha_familiar';

    protected $primaryKey = 'id_ficha';

    protected $fillable = [
        'id_participante',
        'id_estado_ficha_familiar',
        'fecha_registro',
        'fecha_actualizacion',
        'id_usuario_registro',
        'nombre_preferido',
        'direccion_actual',
        'grado_escolar',
        'asignatura_favorita',
        'peso_kg',
        'talla_cm',
        'afiliacion_religiosa',
        'confiesa_jesus',
        'comentarios',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_registro' => 'datetime',
            'fecha_actualizacion' => 'date',
            'peso_kg' => 'decimal:2',
            'talla_cm' => 'decimal:1',
            'confiesa_jesus' => 'boolean',
        ];
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'id_participante', 'id_participante');
    }

    public function estadoFichaFamiliar(): BelongsTo
    {
        return $this->belongsTo(EstadoFichaFamiliar::class, 'id_estado_ficha_familiar', 'id_estado_ficha_familiar');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }

    public function miembrosHogar(): HasMany
    {
        return $this->hasMany(MiembroHogar::class, 'id_ficha', 'id_ficha');
    }

    public function situacionPadres(): HasOne
    {
        return $this->hasOne(SituacionPadres::class, 'id_ficha', 'id_ficha');
    }

    public function interesTarea(): HasMany
    {
        return $this->hasMany(InteresTarea::class, 'id_ficha', 'id_ficha');
    }

    public function revisionFamiliar(): HasOne
    {
        return $this->hasOne(RevisionFamiliar::class, 'id_ficha', 'id_ficha');
    }

    public function bitacorasFichaFamiliar(): HasMany
    {
        return $this->hasMany(BitacoraFichaFamiliar::class, 'id_ficha', 'id_ficha');
    }
}
