<?php

namespace Database\Factories;

use App\Models\Colaborador;
use App\Models\Persona;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Colaborador>
 */
class ColaboradorFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_colaborador' => Persona::factory(),
            'rtn' => fake()->unique()->numerify('##############'),
            'correo' => fake()->unique()->safeEmail(),
            'activo' => true,
        ];
    }
}
