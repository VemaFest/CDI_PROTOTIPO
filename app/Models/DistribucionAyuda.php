<?php

namespace App\Models;

use Database\Factories\DistribucionAyudaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DistribucionAyuda extends ModelBase
{
    /** @use HasFactory<DistribucionAyudaFactory> */
    use HasFactory;

    protected $table = 'distribucion_ayuda';

    protected $primaryKey = 'id_distribucion';

    protected $fillable = [
        'id_tipo_ayuda',
        'id_periodo',
        'descripcion',
        'fecha_registro',
        'id_usuario_registro',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_registro' => 'datetime',
        ];
    }

    public function tipoAyuda(): BelongsTo
    {
        return $this->belongsTo(TipoAyuda::class, 'id_tipo_ayuda', 'id_tipo_ayuda');
    }

    public function periodo(): BelongsTo
    {
        return $this->belongsTo(Periodo::class, 'id_periodo', 'id_periodo');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }

    public function entregasAyuda(): HasMany
    {
        return $this->hasMany(EntregaAyuda::class, 'id_distribucion', 'id_distribucion');
    }
}
