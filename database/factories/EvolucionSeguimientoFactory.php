<?php

namespace Database\Factories;

use App\Models\EvolucionSeguimiento;
use App\Models\SeguimientoSalud;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EvolucionSeguimiento>
 */
class EvolucionSeguimientoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_seguimiento' => SeguimientoSalud::factory(),
            'fecha_evolucion' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'observacion' => fake()->sentence(),
            'id_usuario_registro' => User::factory(),
        ];
    }
}
