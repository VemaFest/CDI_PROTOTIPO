<?php

namespace Database\Factories;

use App\Models\Vacuna;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vacuna>
 */
class VacunaFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'codigo' => strtoupper(fake()->unique()->bothify('??##')),
            'nombre' => 'PR-'.fake()->unique()->numerify('######'),
            'activa' => true,
        ];
    }
}
