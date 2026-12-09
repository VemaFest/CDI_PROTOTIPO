<?php

namespace Database\Factories;

use App\Models\EstadoParticipante;
use App\Models\Participante;
use App\Models\Periodo;
use App\Models\SituacionParticipante;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SituacionParticipante>
 */
class SituacionParticipanteFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_participante' => Participante::factory(),
            'id_periodo' => Periodo::factory(),
            'id_estado_participante' => fn () => EstadoParticipante::query()->inRandomOrder()->value('id_estado_participante') ?? EstadoParticipante::factory(),
            'fecha_efectiva' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'id_usuario_responsable' => User::factory(),
            'fecha_registro' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_cuidador_solicitante' => null,
            'motivo' => fake()->sentence(),
            'id_carta_despedida' => null,
        ];
    }
}
