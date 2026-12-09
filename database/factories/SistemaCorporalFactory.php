<?php

namespace Database\Factories;

use App\Models\SistemaCorporal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SistemaCorporal>
 */
class SistemaCorporalFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'nombre' => 'PR-'.fake()->unique()->numerify('######'),
        ];
    }
}
