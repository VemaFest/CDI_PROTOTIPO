<?php

namespace Database\Factories;

use App\Models\Participante;
use App\Models\Periodo;
use App\Models\Reconocimiento;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reconocimiento>
 */
class ReconocimientoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_participante' => Participante::factory(),
            'id_periodo' => Periodo::factory(),
            'nombre' => fake()->words(2, true),
            'fecha_reconocimiento' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'observaciones' => fake()->sentence(),
            'id_usuario_registro' => User::factory(),
            'fecha_registro' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
        ];
    }
}
