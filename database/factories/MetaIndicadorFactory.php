<?php

namespace Database\Factories;

use App\Models\Indicador;
use App\Models\MetaIndicador;
use App\Models\Periodo;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MetaIndicador>
 */
class MetaIndicadorFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_indicador' => Indicador::factory(),
            'id_periodo' => Periodo::factory(),
            'meta_porcentaje' => fake()->randomFloat(2, 1, 99),
            'id_usuario_registro' => User::factory(),
            'fecha_registro' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
        ];
    }
}
