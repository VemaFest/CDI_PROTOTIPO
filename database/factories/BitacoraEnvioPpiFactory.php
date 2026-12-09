<?php

namespace Database\Factories;

use App\Models\BitacoraEnvioPpi;
use App\Models\EnvioPpi;
use App\Models\EstadoEnvioPpi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BitacoraEnvioPpi>
 */
class BitacoraEnvioPpiFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_envio' => EnvioPpi::factory(),
            'id_estado_anterior' => null,
            'id_estado_nuevo' => fn () => EstadoEnvioPpi::query()->inRandomOrder()->value('id_estado_envio_ppi') ?? EstadoEnvioPpi::factory(),
            'fecha_cambio' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario' => User::factory(),
            'observaciones' => fake()->sentence(),
        ];
    }
}
