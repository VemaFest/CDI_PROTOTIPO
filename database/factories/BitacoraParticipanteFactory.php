<?php

namespace Database\Factories;

use App\Models\BitacoraParticipante;
use App\Models\EstadoParticipante;
use App\Models\Participante;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BitacoraParticipante>
 */
class BitacoraParticipanteFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_participante' => Participante::factory(),
            'id_estado_anterior' => null,
            'id_estado_nuevo' => fn () => EstadoParticipante::query()->inRandomOrder()->value('id_estado_participante') ?? EstadoParticipante::factory(),
            'fecha_cambio' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario' => User::factory(),
            'observaciones' => fake()->sentence(),
        ];
    }
}
