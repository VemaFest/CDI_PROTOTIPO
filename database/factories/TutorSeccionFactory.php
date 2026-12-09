<?php

namespace Database\Factories;

use App\Models\Colaborador;
use App\Models\Seccion;
use App\Models\TutorSeccion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TutorSeccion>
 */
class TutorSeccionFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_seccion' => Seccion::factory(),
            'id_colaborador' => Colaborador::factory(),
            'vigente_desde' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'vigente_hasta' => null,
            'motivo_cambio' => null,
        ];
    }
}
