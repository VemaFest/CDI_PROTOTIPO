<?php

namespace App\Models;

use Database\Factories\ParentescoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Parentesco extends ModelBase
{
    /** @use HasFactory<ParentescoFactory> */
    use HasFactory;

    protected $table = 'parentesco';

    protected $primaryKey = 'id_parentesco';

    protected $fillable = [
        'nombre_parentesco',
    ];

    public function vinculosFamiliar(): HasMany
    {
        return $this->hasMany(VinculoFamiliar::class, 'id_parentesco', 'id_parentesco');
    }
}
