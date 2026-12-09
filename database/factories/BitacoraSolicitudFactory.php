<?php

namespace Database\Factories;

use App\Models\BitacoraSolicitud;
use App\Models\EstadoCupoSolicitud;
use App\Models\Solicitud;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BitacoraSolicitud>
 */
class BitacoraSolicitudFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_solicitud' => Solicitud::factory(),
            'id_estado_anterior' => null,
            'id_estado_nuevo' => fn () => EstadoCupoSolicitud::query()->inRandomOrder()->value('id_estado_cupo_solicitud') ?? EstadoCupoSolicitud::factory(),
            'fecha_cambio' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario' => User::factory(),
            'observaciones' => fake()->sentence(),
        ];
    }
}
