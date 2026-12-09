<?php

namespace App\Models;

use Database\Factories\CierrePeriodoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CierrePeriodo extends ModelBase
{
    /** @use HasFactory<CierrePeriodoFactory> */
    use HasFactory;

    protected $table = 'cierre_periodo';

    protected $primaryKey = 'id_cierre';

    protected $fillable = [
        'id_periodo',
        'fecha_apertura',
        'id_usuario_apertura',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_apertura' => 'datetime',
        ];
    }

    public function periodo(): BelongsTo
    {
        return $this->belongsTo(Periodo::class, 'id_periodo', 'id_periodo');
    }

    public function usuarioApertura(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_apertura', 'id_users');
    }

    public function reportesCierre(): HasMany
    {
        return $this->hasMany(ReporteCierre::class, 'id_cierre', 'id_cierre');
    }

    public function bitacorasCierre(): HasMany
    {
        return $this->hasMany(BitacoraCierre::class, 'id_cierre', 'id_cierre');
    }
}
