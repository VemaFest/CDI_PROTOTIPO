<?php

namespace App\Models;

use Database\Factories\EvidenciaEntregaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvidenciaEntrega extends ModelBase
{
    /** @use HasFactory<EvidenciaEntregaFactory> */
    use HasFactory;

    protected $table = 'evidencia_entrega';

    protected $primaryKey = 'id_regalo';

    public $incrementing = false;

    protected $fillable = [
        'id_regalo',
        'ruta_foto',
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

    public function regalo(): BelongsTo
    {
        return $this->belongsTo(Regalo::class, 'id_regalo', 'id_regalo');
    }

    public function usuarioCarga(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_carga', 'id_users');
    }
}
