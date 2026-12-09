<?php

namespace Database\Factories;

use App\Models\EstadoSolicitudReembolso;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EstadoSolicitudReembolso>
 */
class EstadoSolicitudReembolsoFactory extends Factory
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
