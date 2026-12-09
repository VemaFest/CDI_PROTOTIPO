<?php

namespace Database\Factories;

use App\Models\EstadoSolicitudReembolso;
use App\Models\Participante;
use App\Models\Persona;
use App\Models\SolicitudReembolso;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SolicitudReembolso>
 */
class SolicitudReembolsoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_participante' => Participante::factory(),
            'id_cuidador_solicitante' => Persona::factory(),
            'fecha_recepcion' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'id_estado_solicitud_reembolso' => fn () => EstadoSolicitudReembolso::query()->inRandomOrder()->value('id_estado_solicitud_reembolso') ?? EstadoSolicitudReembolso::factory(),
            'id_usuario_registro' => User::factory(),
        ];
    }
}
