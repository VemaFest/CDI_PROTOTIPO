<?php

namespace Database\Factories;

use App\Models\Persona;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Persona>
 */
class PersonaFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'dni' => fake()->unique()->numerify('#############'),
            'primer_nombre' => fake()->firstName(),
            'segundo_nombre' => fake()->firstName(),
            'primer_apellido' => fake()->lastName(),
            'segundo_apellido' => fake()->lastName(),
            'fecha_nacimiento' => fake()->dateTimeBetween('-18 years', '-5 years')->format('Y-m-d'),
            'id_sexo' => null,
            'telefono' => fake()->numerify('9###-####'),
        ];
    }
}
