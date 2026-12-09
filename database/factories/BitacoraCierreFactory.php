<?php

namespace Database\Factories;

use App\Models\BitacoraCierre;
use App\Models\ReporteCierre;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BitacoraCierre>
 */
class BitacoraCierreFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_reporte_cierre' => ReporteCierre::factory(),
            'id_cierre' => fn (array $atributos) => ReporteCierre::find($atributos['id_reporte_cierre'])->id_cierre,
            'id_estado_anterior' => null,
            'id_estado_nuevo' => 1,
            'fecha_cambio' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario' => User::factory(),
            'observaciones' => fake()->sentence(),
        ];
    }
}
