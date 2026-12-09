<?php

namespace Database\Factories;

use App\Models\FichaFamiliar;
use App\Models\InteresTarea;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InteresTarea>
 */
class InteresTareaFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_ficha' => FichaFamiliar::factory(),
            'categoria' => fake()->randomElement(['ACTIVIDAD_FAVORITA', 'COSA_QUE_LE_GUSTA', 'TAREA']),
            'descripcion' => fake()->text(40),
        ];
    }
}
