<?php

namespace Database\Factories;

use App\Models\ActividadComunitaria;
use App\Models\ParticipacionActividad;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ParticipacionActividad>
 */
class ParticipacionActividadFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_actividad' => ActividadComunitaria::factory(),
            'id_participante' => null,
            'firma_verificada' => false,
            'fecha_verificacion' => null,
            'id_usuario_registro' => User::factory(),
            'fecha_registro' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
        ];
    }
}
