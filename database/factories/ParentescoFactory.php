<?php

namespace Database\Factories;

use App\Models\Parentesco;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Parentesco>
 */
class ParentescoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'nombre_parentesco' => 'PR-'.fake()->unique()->numerify('######'),
        ];
    }
}
