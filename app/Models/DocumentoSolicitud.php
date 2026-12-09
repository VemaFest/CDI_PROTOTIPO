<?php

namespace App\Models;

use Database\Factories\DocumentoSolicitudFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reglas del DDL que la migración no aplica (validarlas en Form Requests o servicios):
 * - CHECK (version > 0)
 */
class DocumentoSolicitud extends ModelBase
{
    /** @use HasFactory<DocumentoSolicitudFactory> */
    use HasFactory;

    protected $table = 'documento_solicitud';

    protected $primaryKey = 'id_documento';

    protected $fillable = [
        'id_solicitud_reembolso',
        'version',
        'ruta_pdf',
        'fecha_carga',
        'id_usuario_carga',
        'id_evento_envio',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'fecha_carga' => 'datetime',
        ];
    }

    public function solicitudReembolso(): BelongsTo
    {
        return $this->belongsTo(SolicitudReembolso::class, 'id_solicitud_reembolso', 'id_solicitud_reembolso');
    }

    public function usuarioCarga(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_carga', 'id_users');
    }

    public function eventoEnvio(): BelongsTo
    {
        return $this->belongsTo(EventoTramite::class, 'id_evento_envio', 'id_evento');
    }
}
