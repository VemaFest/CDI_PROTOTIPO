<?php

namespace Database\Factories;

use App\Models\BitacoraConvocatoria;
use App\Models\Convocatoria;
use App\Models\EstadoConvocatoria;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BitacoraConvocatoria>
 */
class BitacoraConvocatoriaFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_convocatoria' => Convocatoria::factory(),
            'id_estado_anterior' => null,
            'id_estado_nuevo' => fn () => EstadoConvocatoria::query()->inRandomOrder()->value('id_estado_convocatoria') ?? EstadoConvocatoria::factory(),
            'fecha_cambio' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario' => User::factory(),
            'observaciones' => fake()->sentence(),
        ];
    }
}
