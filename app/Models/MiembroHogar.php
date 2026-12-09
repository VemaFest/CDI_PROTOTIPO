<?php

namespace App\Models;

use Database\Factories\MiembroHogarFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MiembroHogar extends ModelBase
{
    /** @use HasFactory<MiembroHogarFactory> */
    use HasFactory;

    protected $table = 'miembro_hogar';

    protected $primaryKey = 'id_miembro';

    protected $fillable = [
        'id_ficha',
        'nombre',
        'rol',
    ];

    public function ficha(): BelongsTo
    {
        return $this->belongsTo(FichaFamiliar::class, 'id_ficha', 'id_ficha');
    }
}
