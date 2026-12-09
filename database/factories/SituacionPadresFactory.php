<?php

namespace Database\Factories;

use App\Models\FichaFamiliar;
use App\Models\SituacionPadres;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SituacionPadres>
 */
class SituacionPadresFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_ficha' => FichaFamiliar::factory(),
            'padres_juntos' => fake()->boolean(),
            'padre_vive_con_beneficiario' => fake()->boolean(),
            'madre_vive_con_beneficiario' => fake()->boolean(),
            'padre_vivo' => fake()->boolean(),
            'madre_viva' => fake()->boolean(),
            'causa_muerte' => null,
            'labor_padre_cuidador' => fake()->text(40),
            'labor_madre_cuidadora' => fake()->text(40),
        ];
    }
}
