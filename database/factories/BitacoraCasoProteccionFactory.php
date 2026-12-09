<?php

namespace Database\Factories;

use App\Models\BitacoraCasoProteccion;
use App\Models\CasoProteccion;
use App\Models\EstadoCasoProteccion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BitacoraCasoProteccion>
 */
class BitacoraCasoProteccionFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_caso' => CasoProteccion::factory(),
            'id_estado_anterior' => null,
            'id_estado_nuevo' => fn () => EstadoCasoProteccion::query()->inRandomOrder()->value('id_estado_caso_proteccion') ?? EstadoCasoProteccion::factory(),
            'fecha_cambio' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario' => User::factory(),
            'observaciones' => fake()->sentence(),
        ];
    }
}
