<?php

namespace Database\Factories;

use App\Models\Sexo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sexo>
 */
class SexoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'nombre' => 'PR-'.fake()->unique()->numerify('######'),
        ];
    }
}
