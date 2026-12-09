<?php

namespace Database\Factories;

use App\Models\ActividadComunitaria;
use App\Models\Convocatoria;
use App\Models\TipoActividad;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ActividadComunitaria>
 */
class ActividadComunitariaFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_convocatoria' => Convocatoria::factory(),
            'id_evidencia' => null,
            'nombre_asistente' => fake()->words(2, true),
            'id_colaborador_tutor' => null,
            'id_tipo_actividad' => fn () => TipoActividad::query()->inRandomOrder()->value('id_tipo_actividad') ?? TipoActividad::factory(),
            'nombre' => fake()->words(2, true),
            'fecha_actividad' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'lugar' => fake()->text(40),
            'organizador' => fake()->text(40),
            'id_usuario_registro' => User::factory(),
            'fecha_registro' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
        ];
    }
}
