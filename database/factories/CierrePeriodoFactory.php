<?php

namespace Database\Factories;

use App\Models\CierrePeriodo;
use App\Models\Periodo;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CierrePeriodo>
 */
class CierrePeriodoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_periodo' => Periodo::factory(),
            'fecha_apertura' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario_apertura' => User::factory(),
        ];
    }
}
