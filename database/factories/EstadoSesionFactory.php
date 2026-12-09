<?php

namespace Database\Factories;

use App\Models\EstadoSesion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EstadoSesion>
 */
class EstadoSesionFactory extends Factory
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
