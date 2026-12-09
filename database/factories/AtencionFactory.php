<?php

namespace Database\Factories;

use App\Models\Atencion;
use App\Models\Participante;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Atencion>
 */
class AtencionFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_participante' => Participante::factory(),
            'id_chequeo' => null,
            'fecha_atencion' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'motivo' => fake()->sentence(),
            'hallazgo' => fake()->sentence(),
            'id_usuario_registro' => User::factory(),
        ];
    }
}
