<?php

namespace Database\Factories;

use App\Models\MallaCurricular;
use App\Models\Programa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MallaCurricular>
 */
class MallaCurricularFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_programa' => Programa::factory(),
            'nombre' => fake()->words(2, true),
            'version' => '2026',
            'edad_minima' => 5,
            'edad_maxima' => 11,
            'descripcion' => fake()->sentence(),
        ];
    }
}
