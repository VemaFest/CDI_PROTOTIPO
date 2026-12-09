<?php

namespace App\Models;

use Database\Factories\ProgramaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Programa extends ModelBase
{
    /** @use HasFactory<ProgramaFactory> */
    use HasFactory;

    protected $table = 'programa';

    protected $primaryKey = 'id_programa';

    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function mallasCurricular(): HasMany
    {
        return $this->hasMany(MallaCurricular::class, 'id_programa', 'id_programa');
    }
}
