<?php

namespace Database\Factories;

use App\Models\TipoAyuda;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TipoAyuda>
 */
class TipoAyudaFactory extends Factory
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
