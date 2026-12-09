<?php

namespace App\Models;

use Database\Factories\BitacoraAsistenciaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BitacoraAsistencia extends Model
{
    /** @use HasFactory<BitacoraAsistenciaFactory> */
    use HasFactory;

    protected $table = 'bitacora_asistencia';

    protected $primaryKey = 'id_bitacora_asistencia';

    public $timestamps = false;

    protected $fillable = [
        'id_asistencia',
        'id_estado_anterior',
        'id_estado_nuevo',
        'fecha_cambio',
        'id_usuario',
        'observaciones',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_cambio' => 'datetime',
        ];
    }

    public function asistencia(): BelongsTo
    {
        return $this->belongsTo(Asistencia::class, 'id_asistencia', 'id_asistencia');
    }

    public function estadoAnterior(): BelongsTo
    {
        return $this->belongsTo(EstadoAsistencia::class, 'id_estado_anterior', 'id_estado_asistencia');
    }

    public function estadoNuevo(): BelongsTo
    {
        return $this->belongsTo(EstadoAsistencia::class, 'id_estado_nuevo', 'id_estado_asistencia');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_users');
    }
}
