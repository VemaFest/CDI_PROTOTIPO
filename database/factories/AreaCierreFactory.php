<?php

namespace Database\Factories;

use App\Models\AreaCierre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AreaCierre>
 */
class AreaCierreFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'nombre' => 'PR-'.fake()->unique()->numerify('######'),
            'activa' => true,
        ];
    }
}
