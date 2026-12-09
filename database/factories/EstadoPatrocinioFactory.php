<?php

namespace Database\Factories;

use App\Models\EstadoPatrocinio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EstadoPatrocinio>
 */
class EstadoPatrocinioFactory extends Factory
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
