<?php

namespace Database\Factories;

use App\Models\Colaborador;
use App\Models\EnvioPpi;
use App\Models\EstadoRespuestaCompassion;
use App\Models\RespuestaCompassion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RespuestaCompassion>
 */
class RespuestaCompassionFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_envio' => EnvioPpi::factory(),
            'id_estado_respuesta_compassion' => fn () => EstadoRespuestaCompassion::query()->inRandomOrder()->value('id_estado_respuesta_compassion') ?? EstadoRespuestaCompassion::factory(),
            'fecha_respuesta' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'porcentaje_ppi' => fake()->randomFloat(2, 1, 99),
            'id_colaborador_registra_respuesta' => Colaborador::factory(),
            'observaciones' => fake()->sentence(),
        ];
    }
}
