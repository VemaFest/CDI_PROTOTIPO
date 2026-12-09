<?php

namespace Database\Factories;

use App\Models\ParadaRuta;
use App\Models\Ruta;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ParadaRuta>
 */
class ParadaRutaFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_ruta' => Ruta::factory(),
            'nombre' => fake()->words(2, true),
            'orden' => fake()->unique()->numberBetween(1, 30000),
            'activa' => true,
        ];
    }
}
