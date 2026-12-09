<?php

namespace Database\Factories;

use App\Models\ChequeoMedico;
use App\Models\ExamenFisico;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExamenFisico>
 */
class ExamenFisicoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_chequeo' => ChequeoMedico::factory(),
            'edema' => false,
            'ictericia' => false,
            'letargo' => false,
            'palidez' => false,
            'problema_piel' => false,
            'otra_apariencia' => fake()->sentence(),
            'cabeza' => fake()->sentence(),
            'torax' => fake()->sentence(),
            'abdomen' => fake()->sentence(),
            'genitourinario' => fake()->sentence(),
            'extremidad' => fake()->sentence(),
            'extremidades_superiores' => fake()->sentence(),
            'extremidades_inferiores' => fake()->sentence(),
            'salud_mental' => fake()->sentence(),
            'signos_abuso_negligencia' => fake()->sentence(),
            'explicacion_sistemas' => fake()->sentence(),
            'desarrollo_motor_grueso' => fake()->sentence(),
            'desarrollo_motor_fino' => fake()->sentence(),
            'desarrollo_lenguaje' => fake()->sentence(),
            'desarrollo_personal_social' => fake()->sentence(),
        ];
    }
}
