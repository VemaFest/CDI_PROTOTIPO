<?php

namespace App\Models;

use Database\Factories\ReconocimientoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reconocimiento extends ModelBase
{
    /** @use HasFactory<ReconocimientoFactory> */
    use HasFactory;

    protected $table = 'reconocimiento';

    protected $primaryKey = 'id_reconocimiento';

    protected $fillable = [
        'id_participante',
        'id_periodo',
        'nombre',
        'fecha_reconocimiento',
        'observaciones',
        'id_usuario_registro',
        'fecha_registro',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_reconocimiento' => 'date',
            'fecha_registro' => 'datetime',
        ];
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'id_participante', 'id_participante');
    }

    public function periodo(): BelongsTo
    {
        return $this->belongsTo(Periodo::class, 'id_periodo', 'id_periodo');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }
}
