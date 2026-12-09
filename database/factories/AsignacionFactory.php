<?php

namespace Database\Factories;

use App\Models\Asignacion;
use App\Models\Colaborador;
use App\Models\EstadoAsignacion;
use App\Models\Participante;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Asignacion>
 */
class AsignacionFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_participante' => Participante::factory(),
            'id_seccion' => null,
            'id_estado_asignacion' => fn () => EstadoAsignacion::query()->inRandomOrder()->value('id_estado_asignacion') ?? EstadoAsignacion::factory(),
            'fecha_registro' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'vigente_desde' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'vigente_hasta' => null,
            'motivo_pendiente' => fake()->sentence(),
            'id_colaborador_asigna' => Colaborador::factory(),
        ];
    }
}
