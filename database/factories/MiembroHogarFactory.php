<?php

namespace Database\Factories;

use App\Models\FichaFamiliar;
use App\Models\MiembroHogar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MiembroHogar>
 */
class MiembroHogarFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_ficha' => FichaFamiliar::factory(),
            'nombre' => fake()->words(2, true),
            'rol' => fake()->text(40),
        ];
    }
}
