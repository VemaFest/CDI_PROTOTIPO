<?php

namespace Database\Factories;

use App\Models\EstadoCierre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EstadoCierre>
 */
class EstadoCierreFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'nombre_estado' => 'Estado '.fake()->unique()->numerify('####'),
        ];
    }
}
