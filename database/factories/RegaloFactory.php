<?php

namespace Database\Factories;

use App\Models\Participante;
use App\Models\Patrocinador;
use App\Models\Regalo;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Regalo>
 */
class RegaloFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_participante' => Participante::factory(),
            'id_patrocinador' => Patrocinador::factory(),
            'fecha_recepcion' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'fecha_entrega' => '2026-11-30',
            'id_usuario_registro' => User::factory(),
            'id_usuario_entrega' => null,
        ];
    }
}
