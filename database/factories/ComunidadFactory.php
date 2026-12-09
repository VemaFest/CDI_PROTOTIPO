<?php

namespace Database\Factories;

use App\Models\Comunidad;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comunidad>
 */
class ComunidadFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'nombre_comunidad' => 'Comunidad de prueba '.fake()->unique()->numerify('####'),
        ];
    }
}
