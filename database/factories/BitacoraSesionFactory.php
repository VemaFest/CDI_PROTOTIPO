<?php

namespace Database\Factories;

use App\Models\BitacoraSesion;
use App\Models\EstadoSesion;
use App\Models\Sesion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BitacoraSesion>
 */
class BitacoraSesionFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_sesion' => Sesion::factory(),
            'id_estado_anterior' => null,
            'id_estado_nuevo' => fn () => EstadoSesion::query()->inRandomOrder()->value('id_estado_sesion') ?? EstadoSesion::factory(),
            'fecha_cambio' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario' => User::factory(),
            'observaciones' => fake()->sentence(),
        ];
    }
}
