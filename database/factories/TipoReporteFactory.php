<?php

namespace Database\Factories;

use App\Models\AreaCierre;
use App\Models\TipoReporte;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TipoReporte>
 */
class TipoReporteFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_area' => fn () => AreaCierre::query()->inRandomOrder()->value('id_area') ?? AreaCierre::factory(),
            'proceso_origen' => 6,
            'nombre' => fake()->words(2, true),
            'requerido' => true,
            'activo' => true,
        ];
    }
}
