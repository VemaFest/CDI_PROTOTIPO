<?php

namespace App\Models;

use Database\Factories\ActividadComunitariaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ActividadComunitaria extends ModelBase
{
    /** @use HasFactory<ActividadComunitariaFactory> */
    use HasFactory;

    protected $table = 'actividad_comunitaria';

    protected $primaryKey = 'id_actividad';

    protected $fillable = [
        'id_convocatoria',
        'id_evidencia',
        'nombre_asistente',
        'id_colaborador_tutor',
        'id_tipo_actividad',
        'nombre',
        'fecha_actividad',
        'lugar',
        'organizador',
        'id_usuario_registro',
        'fecha_registro',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_actividad' => 'date',
            'fecha_registro' => 'datetime',
        ];
    }

    public function convocatoria(): BelongsTo
    {
        return $this->belongsTo(Convocatoria::class, 'id_convocatoria', 'id_convocatoria');
    }

    public function evidencia(): BelongsTo
    {
        return $this->belongsTo(EvidenciaActividad::class, 'id_evidencia', 'id_evidencia');
    }

    public function colaboradorTutor(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class, 'id_colaborador_tutor', 'id_colaborador');
    }

    public function tipoActividad(): BelongsTo
    {
        return $this->belongsTo(TipoActividad::class, 'id_tipo_actividad', 'id_tipo_actividad');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }

    public function responsablesActividad(): HasMany
    {
        return $this->hasMany(ResponsableActividad::class, 'id_actividad', 'id_actividad');
    }

    public function participacionesActividad(): HasMany
    {
        return $this->hasMany(ParticipacionActividad::class, 'id_actividad', 'id_actividad');
    }
}
