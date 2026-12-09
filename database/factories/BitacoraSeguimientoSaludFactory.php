<?php

namespace Database\Factories;

use App\Models\BitacoraSeguimientoSalud;
use App\Models\EstadoSeguimientoSalud;
use App\Models\SeguimientoSalud;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BitacoraSeguimientoSalud>
 */
class BitacoraSeguimientoSaludFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_seguimiento' => SeguimientoSalud::factory(),
            'id_estado_anterior' => null,
            'id_estado_nuevo' => fn () => EstadoSeguimientoSalud::query()->inRandomOrder()->value('id_estado_seguimiento_salud') ?? EstadoSeguimientoSalud::factory(),
            'fecha_cambio' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario' => User::factory(),
            'observaciones' => fake()->sentence(),
        ];
    }
}
