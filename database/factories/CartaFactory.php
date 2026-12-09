<?php

namespace Database\Factories;

use App\Models\Carta;
use App\Models\Participante;
use App\Models\Patrocinador;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Carta>
 */
class CartaFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_participante' => Participante::factory(),
            'id_patrocinador' => Patrocinador::factory(),
        ];
    }
}
