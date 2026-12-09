<?php

namespace App\Models;

use Database\Factories\CasoProteccionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CasoProteccion extends ModelBase
{
    /** @use HasFactory<CasoProteccionFactory> */
    use HasFactory;

    protected $table = 'caso_proteccion';

    protected $primaryKey = 'id_caso';

    protected $fillable = [
        'id_participante',
        'fecha_caso',
        'situacion',
        'acciones',
        'id_estado_caso_proteccion',
        'id_usuario_responsable',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_caso' => 'date',
        ];
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'id_participante', 'id_participante');
    }

    public function estadoCasoProteccion(): BelongsTo
    {
        return $this->belongsTo(EstadoCasoProteccion::class, 'id_estado_caso_proteccion', 'id_estado_caso_proteccion');
    }

    public function usuarioResponsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_responsable', 'id_users');
    }

    public function seguimientosSalud(): HasMany
    {
        return $this->hasMany(SeguimientoSalud::class, 'id_caso', 'id_caso');
    }

    public function adjuntosSalud(): HasMany
    {
        return $this->hasMany(AdjuntoSalud::class, 'id_caso', 'id_caso');
    }

    public function bitacorasCasoProteccion(): HasMany
    {
        return $this->hasMany(BitacoraCasoProteccion::class, 'id_caso', 'id_caso');
    }
}
