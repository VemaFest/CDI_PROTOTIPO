<?php

namespace Database\Factories;

use App\Models\Asignacion;
use App\Models\BitacoraAsignacion;
use App\Models\EstadoAsignacion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BitacoraAsignacion>
 */
class BitacoraAsignacionFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_asignacion' => Asignacion::factory(),
            'id_estado_anterior' => null,
            'id_estado_nuevo' => fn () => EstadoAsignacion::query()->inRandomOrder()->value('id_estado_asignacion') ?? EstadoAsignacion::factory(),
            'fecha_cambio' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario' => User::factory(),
            'observaciones' => fake()->sentence(),
        ];
    }
}
