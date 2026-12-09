<?php

namespace App\Models;

use Database\Factories\SesionSeccionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SesionSeccion extends ModelBase
{
    /** @use HasFactory<SesionSeccionFactory> */
    use HasFactory;

    protected $table = 'sesion_seccion';

    protected $primaryKey = 'id_sesion_seccion';

    protected $fillable = [
        'id_sesion',
        'id_seccion',
    ];

    public function sesion(): BelongsTo
    {
        return $this->belongsTo(Sesion::class, 'id_sesion', 'id_sesion');
    }

    public function seccion(): BelongsTo
    {
        return $this->belongsTo(Seccion::class, 'id_seccion', 'id_seccion');
    }
}
