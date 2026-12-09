<?php

namespace App\Models;

use Database\Factories\AtencionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Atencion extends ModelBase
{
    /** @use HasFactory<AtencionFactory> */
    use HasFactory;

    protected $table = 'atencion';

    protected $primaryKey = 'id_atencion';

    protected $fillable = [
        'id_participante',
        'id_chequeo',
        'fecha_atencion',
        'motivo',
        'hallazgo',
        'id_usuario_registro',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_atencion' => 'date',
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

    public function chequeo(): BelongsTo
    {
        return $this->belongsTo(ChequeoMedico::class, 'id_chequeo', 'id_chequeo');
    }

    public function seguimientosSalud(): HasMany
    {
        return $this->hasMany(SeguimientoSalud::class, 'id_atencion', 'id_atencion');
    }

    public function adjuntosSalud(): HasMany
    {
        return $this->hasMany(AdjuntoSalud::class, 'id_atencion', 'id_atencion');
    }
}
