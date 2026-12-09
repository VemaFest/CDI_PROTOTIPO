<?php

namespace Database\Factories;

use App\Models\BitacoraRecorrido;
use App\Models\EstadoRecorrido;
use App\Models\Recorrido;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BitacoraRecorrido>
 */
class BitacoraRecorridoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_recorrido' => Recorrido::factory(),
            'id_estado_anterior' => null,
            'id_estado_nuevo' => fn () => EstadoRecorrido::query()->inRandomOrder()->value('id_estado_recorrido') ?? EstadoRecorrido::factory(),
            'fecha_cambio' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario' => User::factory(),
            'observaciones' => fake()->sentence(),
        ];
    }
}
