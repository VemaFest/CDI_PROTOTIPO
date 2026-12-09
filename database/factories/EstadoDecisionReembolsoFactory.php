<?php

namespace Database\Factories;

use App\Models\EstadoDecisionReembolso;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EstadoDecisionReembolso>
 */
class EstadoDecisionReembolsoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'codigo' => 'PR-'.fake()->unique()->numerify('######'),
            'nombre' => fake()->words(2, true),
        ];
    }
}
