<?php

namespace App\Models;

use Database\Factories\ChequeoSistemaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChequeoSistema extends ModelBase
{
    /** @use HasFactory<ChequeoSistemaFactory> */
    use HasFactory;

    protected $table = 'chequeo_sistema';

    protected $primaryKey = 'id_chequeo_sistema';

    protected $fillable = [
        'id_chequeo',
        'id_sistema',
    ];

    public function chequeo(): BelongsTo
    {
        return $this->belongsTo(ChequeoMedico::class, 'id_chequeo', 'id_chequeo');
    }

    public function sistema(): BelongsTo
    {
        return $this->belongsTo(SistemaCorporal::class, 'id_sistema', 'id_sistema');
    }
}
