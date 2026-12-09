<?php

namespace Database\Factories;

use App\Models\CasoSeguimiento;
use App\Models\RevisionSeguimiento;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RevisionSeguimiento>
 */
class RevisionSeguimientoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_caso_seguimiento' => CasoSeguimiento::factory(),
            'id_evidencia' => null,
            'fecha_revision' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'observaciones' => fake()->sentence(),
            'acuerdos' => fake()->sentence(),
            'resultado' => fake()->sentence(),
            'proxima_revision' => '2026-11-30',
            'id_usuario_registro' => User::factory(),
            'fecha_registro' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
        ];
    }
}
