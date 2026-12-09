<?php

namespace Database\Factories;

use App\Models\EstadoPatrocinio;
use App\Models\Participante;
use App\Models\Patrocinio;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patrocinio>
 */
class PatrocinioFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_participante' => Participante::factory(),
            'id_patrocinador' => null,
            'id_estado_patrocinio' => fn () => EstadoPatrocinio::query()->inRandomOrder()->value('id_estado_patrocinio') ?? EstadoPatrocinio::factory(),
            'fecha_asignacion' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'vigente_hasta' => null,
            'id_usuario_registro' => User::factory(),
        ];
    }
}
