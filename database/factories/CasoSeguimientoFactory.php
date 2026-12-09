<?php

namespace Database\Factories;

use App\Models\CasoSeguimiento;
use App\Models\Colaborador;
use App\Models\EstadoCasoSeguimiento;
use App\Models\Participante;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CasoSeguimiento>
 */
class CasoSeguimientoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_participante' => Participante::factory(),
            'fecha_apertura' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'situacion' => fake()->sentence(),
            'apoyo_acordado' => fake()->sentence(),
            'id_colaborador_responsable' => Colaborador::factory(),
            'proxima_revision' => '2026-11-30',
            'id_estado_caso_seguimiento' => fn () => EstadoCasoSeguimiento::query()->inRandomOrder()->value('id_estado_caso_seguimiento') ?? EstadoCasoSeguimiento::factory(),
            'fecha_cierre' => null,
            'resultado_cierre' => null,
            'id_usuario_registro' => User::factory(),
            'fecha_registro' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
        ];
    }
}
