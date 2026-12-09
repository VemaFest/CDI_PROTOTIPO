<?php

namespace Database\Factories;

use App\Models\TipoActividad;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TipoActividad>
 */
class TipoActividadFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'nombre' => 'PR-'.fake()->unique()->numerify('######'),
            'activo' => true,
        ];
    }
}
