<?php

namespace Database\Factories;

use App\Models\Colaborador;
use App\Models\EnvioPpi;
use App\Models\EstadoParticipante;
use App\Models\Participante;
use App\Models\Persona;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Participante>
 */
class ParticipanteFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_participante' => Persona::factory(),
            'id_envio_ppi' => EnvioPpi::factory(),
            'codigo_participante' => 'HO0702-'.fake()->unique()->numerify('#####'),
            'correlativo_matricula' => 'PR-'.fake()->unique()->numerify('######'),
            'fecha_matricula' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_estado_participante' => fn () => EstadoParticipante::query()->inRandomOrder()->value('id_estado_participante') ?? EstadoParticipante::factory(),
            'id_colaborador_matricula' => Colaborador::factory(),
        ];
    }
}
