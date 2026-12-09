<?php

namespace Database\Factories;

use App\Models\EvidenciaSeguimiento;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EvidenciaSeguimiento>
 */
class EvidenciaSeguimientoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'nombre' => fake()->words(2, true),
            'ruta_archivo' => 'pruebas/'.fake()->uuid().'.pdf',
            'fecha_carga' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario_carga' => User::factory(),
        ];
    }
}
