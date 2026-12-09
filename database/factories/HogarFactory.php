<?php

namespace Database\Factories;

use App\Models\Comunidad;
use App\Models\Hogar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Hogar>
 */
class HogarFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_comunidad' => Comunidad::factory(),
            'direccion' => fake()->address(),
            'fecha_registro' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
        ];
    }
}
