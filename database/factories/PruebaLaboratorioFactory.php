<?php

namespace Database\Factories;

use App\Models\ChequeoMedico;
use App\Models\PruebaLaboratorio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PruebaLaboratorio>
 */
class PruebaLaboratorioFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_chequeo' => ChequeoMedico::factory(),
            'tipo' => 'HEMOGRAMA',
            'descripcion_otra' => null,
            'hallazgos' => fake()->sentence(),
        ];
    }
}
