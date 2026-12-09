<?php

namespace Database\Factories;

use App\Models\HorarioSeccion;
use App\Models\Seccion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HorarioSeccion>
 */
class HorarioSeccionFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_seccion' => Seccion::factory(),
            'dia_semana' => fake()->numberBetween(1, 5),
            'hora_inicio' => '08:00:00',
            'hora_fin' => '10:00:00',
            'vigente_desde' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'vigente_hasta' => null,
        ];
    }
}
