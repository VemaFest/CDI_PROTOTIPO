<?php

namespace App\Models;

use Database\Factories\SistemaCorporalFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SistemaCorporal extends ModelBase
{
    /** @use HasFactory<SistemaCorporalFactory> */
    use HasFactory;

    protected $table = 'sistema_corporal';

    protected $primaryKey = 'id_sistema';

    protected $fillable = [
        'nombre',
    ];

    public function chequeosSistema(): HasMany
    {
        return $this->hasMany(ChequeoSistema::class, 'id_sistema', 'id_sistema');
    }
}
