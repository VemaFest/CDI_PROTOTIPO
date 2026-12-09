<?php

namespace App\Models;

use Database\Factories\CartaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Carta extends ModelBase
{
    /** @use HasFactory<CartaFactory> */
    use HasFactory;

    protected $table = 'carta';

    protected $primaryKey = 'id_carta';

    protected $fillable = [
        'id_participante',
        'id_patrocinador',
    ];

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'id_participante', 'id_participante');
    }

    public function patrocinador(): BelongsTo
    {
        return $this->belongsTo(Patrocinador::class, 'id_patrocinador', 'id_patrocinador');
    }

    public function situacionParticipante(): HasOne
    {
        return $this->hasOne(SituacionParticipante::class, 'id_carta_despedida', 'id_carta');
    }

    public function movimientosCarta(): HasMany
    {
        return $this->hasMany(MovimientoCarta::class, 'id_carta', 'id_carta');
    }
}
