<?php

namespace App\Models;

use Database\Factories\EntregaChequeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EntregaCheque extends ModelBase
{
    /** @use HasFactory<EntregaChequeFactory> */
    use HasFactory;

    protected $table = 'entrega_cheque';

    protected $primaryKey = 'id_solicitud_reembolso';

    public $incrementing = false;

    protected $fillable = [
        'id_solicitud_reembolso',
        'fecha_entrega',
        'id_cuidador_receptor',
        'id_usuario_registro',
        'registrado_en',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_entrega' => 'date',
            'registrado_en' => 'datetime',
        ];
    }

    public function solicitudReembolso(): BelongsTo
    {
        return $this->belongsTo(SolicitudReembolso::class, 'id_solicitud_reembolso', 'id_solicitud_reembolso');
    }

    public function cuidadorReceptor(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'id_cuidador_receptor', 'id_persona');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }
}
