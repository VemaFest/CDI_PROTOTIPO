<?php

namespace Database\Factories;

use App\Models\Colaborador;
use App\Models\RegistroRacion;
use App\Models\Sesion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RegistroRacion>
 */
class RegistroRacionFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_sesion' => Sesion::factory(),
            'fecha_servicio' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'cantidad_prevista' => fake()->numberBetween(1, 60),
            'cantidad_servida' => fake()->numberBetween(1, 60),
            'id_colaborador_responsable' => Colaborador::factory(),
            'id_usuario_registro' => User::factory(),
            'fecha_registro' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
        ];
    }
}
