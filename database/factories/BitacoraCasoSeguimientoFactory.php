<?php

namespace Database\Factories;

use App\Models\BitacoraCasoSeguimiento;
use App\Models\CasoSeguimiento;
use App\Models\EstadoCasoSeguimiento;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BitacoraCasoSeguimiento>
 */
class BitacoraCasoSeguimientoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_caso_seguimiento' => CasoSeguimiento::factory(),
            'id_estado_anterior' => null,
            'id_estado_nuevo' => fn () => EstadoCasoSeguimiento::query()->inRandomOrder()->value('id_estado_caso_seguimiento') ?? EstadoCasoSeguimiento::factory(),
            'fecha_cambio' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario' => User::factory(),
            'observaciones' => fake()->sentence(),
        ];
    }
}
