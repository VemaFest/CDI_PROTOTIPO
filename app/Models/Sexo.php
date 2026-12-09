<?php

namespace App\Models;

use Database\Factories\SexoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sexo extends ModelBase
{
    /** @use HasFactory<SexoFactory> */
    use HasFactory;

    protected $table = 'sexo';

    protected $primaryKey = 'id_sexo';

    protected $fillable = [
        'nombre',
    ];

    public function personas(): HasMany
    {
        return $this->hasMany(Persona::class, 'id_sexo', 'id_sexo');
    }
}
