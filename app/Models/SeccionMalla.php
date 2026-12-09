<?php

namespace App\Models;

use Database\Factories\SeccionMallaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeccionMalla extends ModelBase
{
    /** @use HasFactory<SeccionMallaFactory> */
    use HasFactory;

    protected $table = 'seccion_malla';

    protected $primaryKey = 'id_seccion_malla';

    protected $fillable = [
        'id_seccion',
        'id_malla',
    ];

    public function seccion(): BelongsTo
    {
        return $this->belongsTo(Seccion::class, 'id_seccion', 'id_seccion');
    }

    public function malla(): BelongsTo
    {
        return $this->belongsTo(MallaCurricular::class, 'id_malla', 'id_malla');
    }
}
