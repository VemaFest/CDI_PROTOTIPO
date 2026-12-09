<?php

namespace Database\Factories;

use App\Models\Aviso;
use App\Models\BitacoraAviso;
use App\Models\EstadoAviso;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BitacoraAviso>
 */
class BitacoraAvisoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_aviso' => Aviso::factory(),
            'id_estado_anterior' => null,
            'id_estado_nuevo' => fn () => EstadoAviso::query()->inRandomOrder()->value('id_estado_aviso') ?? EstadoAviso::factory(),
            'fecha_cambio' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario' => User::factory(),
            'observaciones' => fake()->sentence(),
        ];
    }
}
