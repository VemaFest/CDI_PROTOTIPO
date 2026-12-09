<?php

namespace App\Models;

use Database\Factories\HogarFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hogar extends ModelBase
{
    /** @use HasFactory<HogarFactory> */
    use HasFactory;

    protected $table = 'hogar';

    protected $primaryKey = 'id_hogar';

    protected $fillable = [
        'id_comunidad',
        'direccion',
        'fecha_registro',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'fecha_registro' => 'datetime',
        ];
    }

    public function comunidad(): BelongsTo
    {
        return $this->belongsTo(Comunidad::class, 'id_comunidad', 'id_comunidad');
    }

    public function vinculosFamiliar(): HasMany
    {
        return $this->hasMany(VinculoFamiliar::class, 'id_hogar', 'id_hogar');
    }
}
