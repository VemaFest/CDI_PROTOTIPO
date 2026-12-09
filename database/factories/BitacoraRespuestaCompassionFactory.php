<?php

namespace Database\Factories;

use App\Models\BitacoraRespuestaCompassion;
use App\Models\EstadoRespuestaCompassion;
use App\Models\RespuestaCompassion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BitacoraRespuestaCompassion>
 */
class BitacoraRespuestaCompassionFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_respuesta_compassion' => RespuestaCompassion::factory(),
            'id_estado_anterior' => null,
            'id_estado_nuevo' => fn () => EstadoRespuestaCompassion::query()->inRandomOrder()->value('id_estado_respuesta_compassion') ?? EstadoRespuestaCompassion::factory(),
            'fecha_cambio' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario' => User::factory(),
            'observaciones' => fake()->sentence(),
        ];
    }
}
