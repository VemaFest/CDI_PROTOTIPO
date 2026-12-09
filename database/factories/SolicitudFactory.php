<?php

namespace Database\Factories;

use App\Models\Colaborador;
use App\Models\Comunidad;
use App\Models\Convocatoria;
use App\Models\EstadoCupoSolicitud;
use App\Models\Solicitud;
use App\Models\VinculoFamiliar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Solicitud>
 */
class SolicitudFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_convocatoria' => Convocatoria::factory(),
            'correlativo' => fake()->text(30),
            'id_candidato' => fn () => VinculoFamiliar::factory()->create()->id_candidato,
            'vinculo_desde' => fn (array $atributos) => VinculoFamiliar::where('id_candidato', $atributos['id_candidato'])->value('vigente_desde'),
            'fecha_recepcion' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_comunidad_recepcion' => Comunidad::factory(),
            'domicilio_recepcion' => fake()->address(),
            'minutos_traslado' => fake()->numberBetween(1, 60),
            'valoracion_espiritual' => fake()->numberBetween(1, 10),
            'id_colaborador_receptor' => Colaborador::factory(),
            'id_estado_cupo_solicitud' => fn () => EstadoCupoSolicitud::query()->inRandomOrder()->value('id_estado_cupo_solicitud') ?? EstadoCupoSolicitud::factory(),
            'fecha_decision_cupo' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_colaborador_registra_cupo' => null,
            'motivo_cupo' => fake()->sentence(),
        ];
    }
}
