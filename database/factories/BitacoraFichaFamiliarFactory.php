<?php

namespace Database\Factories;

use App\Models\BitacoraFichaFamiliar;
use App\Models\EstadoFichaFamiliar;
use App\Models\FichaFamiliar;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BitacoraFichaFamiliar>
 */
class BitacoraFichaFamiliarFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_ficha' => FichaFamiliar::factory(),
            'id_estado_anterior' => null,
            'id_estado_nuevo' => fn () => EstadoFichaFamiliar::query()->inRandomOrder()->value('id_estado_ficha_familiar') ?? EstadoFichaFamiliar::factory(),
            'fecha_cambio' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario' => User::factory(),
            'observaciones' => fake()->sentence(),
        ];
    }
}
