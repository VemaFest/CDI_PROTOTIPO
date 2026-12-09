<?php

namespace App\Models;

use Database\Factories\ChequeoMedicoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (estatus_desnutricion IN ('NO', 'LEVE', 'MODERADO', 'GRAVE'))
 * - CHECK ((presion_sistolica IS NULL) = (presion_diastolica IS NULL))
 * - CHECK (peso_kg >= 0)
 * - CHECK (estatura_cm >= 0)
 * - CHECK (perimetro_cefalico_cm >= 0)
 * - CHECK (temperatura_c >= 0)
 * - CHECK (pulso >= 0)
 * - CHECK (respiracion >= 0)
 * - CHECK (presion_sistolica >= 0)
 * - CHECK (presion_diastolica >= 0)
 * - CHECK (num_nulls(id_usuario_firma, ruta_firma_insertada, firmado_en) IN (0, 3))
 */
class ChequeoMedico extends ModelBase
{
    /** @use HasFactory<ChequeoMedicoFactory> */
    use HasFactory;

    protected $table = 'chequeo_medico';

    protected $primaryKey = 'id_chequeo';

    protected $fillable = [
        'id_participante',
        'fecha_revision',
        'version_formulario',
        'id_usuario_registro',
        'fecha_registro',
        'peso_kg',
        'estatura_cm',
        'perimetro_cefalico_cm',
        'estatus_desnutricion',
        'temperatura_c',
        'pulso',
        'respiracion',
        'presion_sistolica',
        'presion_diastolica',
        'comentarios_signos',
        'vitamina_a_ultima_dosis',
        'desparasitacion_ultima_dosis',
        'vacunas_infantiles_completas',
        'otras_inmunizaciones',
        'historia_medica',
        'hallazgos_importantes',
        'diagnostico',
        'codigo_cie',
        'terapia_recomendacion',
        'examinador_nombre',
        'examinador_credenciales',
        'examinador_fecha',
        'id_usuario_firma',
        'ruta_firma_insertada',
        'firmado_en',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_revision' => 'date',
            'fecha_registro' => 'datetime',
            'peso_kg' => 'decimal:2',
            'estatura_cm' => 'decimal:1',
            'perimetro_cefalico_cm' => 'decimal:1',
            'temperatura_c' => 'decimal:1',
            'pulso' => 'integer',
            'respiracion' => 'integer',
            'presion_sistolica' => 'integer',
            'presion_diastolica' => 'integer',
            'vitamina_a_ultima_dosis' => 'date',
            'desparasitacion_ultima_dosis' => 'date',
            'vacunas_infantiles_completas' => 'boolean',
            'examinador_fecha' => 'date',
            'firmado_en' => 'datetime',
        ];
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'id_participante', 'id_participante');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }

    public function usuarioFirma(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_firma', 'id_users');
    }

    public function examenFisico(): HasOne
    {
        return $this->hasOne(ExamenFisico::class, 'id_chequeo', 'id_chequeo');
    }

    public function chequeosSistema(): HasMany
    {
        return $this->hasMany(ChequeoSistema::class, 'id_chequeo', 'id_chequeo');
    }

    public function pruebasLaboratorio(): HasMany
    {
        return $this->hasMany(PruebaLaboratorio::class, 'id_chequeo', 'id_chequeo');
    }

    public function aplicacionesVacuna(): HasMany
    {
        return $this->hasMany(AplicacionVacuna::class, 'id_chequeo', 'id_chequeo');
    }

    public function atenciones(): HasMany
    {
        return $this->hasMany(Atencion::class, 'id_chequeo', 'id_chequeo');
    }

    public function seguimientosSalud(): HasMany
    {
        return $this->hasMany(SeguimientoSalud::class, 'id_chequeo', 'id_chequeo');
    }

    public function adjuntosSalud(): HasMany
    {
        return $this->hasMany(AdjuntoSalud::class, 'id_chequeo', 'id_chequeo');
    }
}
