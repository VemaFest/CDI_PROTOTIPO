<?php

namespace Database\Factories;

use App\Models\EventoTramite;
use App\Models\SolicitudReembolso;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EventoTramite>
 */
class EventoTramiteFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_solicitud_reembolso' => SolicitudReembolso::factory(),
            'tipo' => 'ENVIO',
            'fecha_evento' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'id_estado_decision_reembolso' => null,
            'observaciones' => fake()->sentence(),
            'id_usuario_registro' => User::factory(),
            'registrado_en' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
        ];
    }
}
