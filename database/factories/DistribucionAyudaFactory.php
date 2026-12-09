<?php

namespace Database\Factories;

use App\Models\DistribucionAyuda;
use App\Models\Periodo;
use App\Models\TipoAyuda;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DistribucionAyuda>
 */
class DistribucionAyudaFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_tipo_ayuda' => fn () => TipoAyuda::query()->inRandomOrder()->value('id_tipo_ayuda') ?? TipoAyuda::factory(),
            'id_periodo' => Periodo::factory(),
            'descripcion' => fake()->text(40),
            'fecha_registro' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario_registro' => User::factory(),
        ];
    }
}
