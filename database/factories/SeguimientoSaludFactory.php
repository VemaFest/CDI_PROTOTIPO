<?php

namespace Database\Factories;

use App\Models\ChequeoMedico;
use App\Models\EstadoSeguimientoSalud;
use App\Models\SeguimientoSalud;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SeguimientoSalud>
 */
class SeguimientoSaludFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_chequeo' => ChequeoMedico::factory(),
            'id_atencion' => null,
            'id_caso' => null,
            'fecha_referencia' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'motivo' => fake()->sentence(),
            'destino_referencia' => fake()->text(40),
            'proxima_revision' => '2026-11-30',
            'id_estado_seguimiento_salud' => fn () => EstadoSeguimientoSalud::query()->inRandomOrder()->value('id_estado_seguimiento_salud') ?? EstadoSeguimientoSalud::factory(),
            'resultado' => fake()->sentence(),
            'fecha_cierre' => null,
            'id_usuario_responsable' => User::factory(),
        ];
    }
}
