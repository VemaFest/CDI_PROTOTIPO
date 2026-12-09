<?php

namespace Database\Factories;

use App\Models\AplicacionVacuna;
use App\Models\Participante;
use App\Models\User;
use App\Models\Vacuna;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AplicacionVacuna>
 */
class AplicacionVacunaFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_participante' => Participante::factory(),
            'id_vacuna' => fn () => Vacuna::query()->inRandomOrder()->value('id_vacuna') ?? Vacuna::factory(),
            'dosis' => fake()->randomElement(['1', '2', '3', 'R']),
            'fecha_aplicacion' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'id_chequeo' => null,
            'observaciones' => fake()->sentence(),
            'id_usuario_registro' => User::factory(),
        ];
    }
}
