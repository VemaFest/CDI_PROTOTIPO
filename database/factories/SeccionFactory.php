<?php

namespace Database\Factories;

use App\Models\Grupo;
use App\Models\Periodo;
use App\Models\Seccion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Seccion>
 */
class SeccionFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_grupo' => Grupo::factory(),
            'id_periodo' => Periodo::factory(),
            'letra' => fake()->randomElement(['A', 'B', 'C']),
            'cupo_maximo' => 32,
            'fecha_apertura' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'fecha_cierre' => null,
        ];
    }
}
