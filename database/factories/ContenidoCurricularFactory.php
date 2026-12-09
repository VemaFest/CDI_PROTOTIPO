<?php

namespace Database\Factories;

use App\Models\ContenidoCurricular;
use App\Models\MallaCurricular;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContenidoCurricular>
 */
class ContenidoCurricularFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_malla' => MallaCurricular::factory(),
            'tipo' => fake()->randomElement(['LECCION', 'ACTIVIDAD']),
            'tema' => fake()->text(40),
            'objetivo' => fake()->sentence(),
            'orden_leccion' => fake()->unique()->numberBetween(1, 30000),
            'descripcion' => fake()->sentence(),
        ];
    }
}
