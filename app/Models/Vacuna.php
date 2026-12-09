<?php

namespace App\Models;

use Database\Factories\VacunaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vacuna extends ModelBase
{
    /** @use HasFactory<VacunaFactory> */
    use HasFactory;

    protected $table = 'vacuna';

    protected $primaryKey = 'id_vacuna';

    protected $fillable = [
        'codigo',
        'nombre',
        'activa',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
        ];
    }

    public function aplicacionesVacuna(): HasMany
    {
        return $this->hasMany(AplicacionVacuna::class, 'id_vacuna', 'id_vacuna');
    }
}
