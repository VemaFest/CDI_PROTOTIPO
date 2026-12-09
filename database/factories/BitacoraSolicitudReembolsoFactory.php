<?php

namespace Database\Factories;

use App\Models\BitacoraSolicitudReembolso;
use App\Models\EstadoSolicitudReembolso;
use App\Models\SolicitudReembolso;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BitacoraSolicitudReembolso>
 */
class BitacoraSolicitudReembolsoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_solicitud_reembolso' => SolicitudReembolso::factory(),
            'id_estado_anterior' => null,
            'id_estado_nuevo' => fn () => EstadoSolicitudReembolso::query()->inRandomOrder()->value('id_estado_solicitud_reembolso') ?? EstadoSolicitudReembolso::factory(),
            'fecha_cambio' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario' => User::factory(),
            'observaciones' => fake()->sentence(),
        ];
    }
}
