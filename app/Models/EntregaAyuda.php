<?php

namespace App\Models;

use Database\Factories\EntregaAyudaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (cantidad_prevista >= 0 AND cantidad_entregada >= 0)
 * - CHECK (firma_verificada = (fecha_verificacion IS NOT NULL) AND firma_verificada = (id_usuario_verificacion IS NOT NULL))
 * - CHECK (NOT firma_verificada OR fecha_entrega IS NOT NULL)
 */
class EntregaAyuda extends ModelBase
{
    /** @use HasFactory<EntregaAyudaFactory> */
    use HasFactory;

    protected $table = 'entrega_ayuda';

    protected $primaryKey = 'id_entrega';

    protected $fillable = [
        'id_distribucion',
        'id_participante',
        'id_estado_entrega_ayuda',
        'cantidad_prevista',
        'cantidad_entregada',
        'fecha_entrega',
        'firma_verificada',
        'fecha_verificacion',
        'id_usuario_registro',
        'id_usuario_verificacion',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'cantidad_prevista' => 'integer',
            'cantidad_entregada' => 'integer',
            'fecha_entrega' => 'date',
            'firma_verificada' => 'boolean',
            'fecha_verificacion' => 'datetime',
        ];
    }

    public function distribucion(): BelongsTo
    {
        return $this->belongsTo(DistribucionAyuda::class, 'id_distribucion', 'id_distribucion');
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'id_participante', 'id_participante');
    }

    public function estadoEntregaAyuda(): BelongsTo
    {
        return $this->belongsTo(EstadoEntregaAyuda::class, 'id_estado_entrega_ayuda', 'id_estado_entrega_ayuda');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_users');
    }

    public function usuarioVerificacion(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_verificacion', 'id_users');
    }

    public function bitacorasEntregaAyuda(): HasMany
    {
        return $this->hasMany(BitacoraEntregaAyuda::class, 'id_entrega', 'id_entrega');
    }
}
