<?php

namespace Database\Factories;

use App\Models\Colaborador;
use App\Models\EvaluacionIndividual;
use App\Models\MetaIndicador;
use App\Models\Participante;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EvaluacionIndividual>
 */
class EvaluacionIndividualFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_participante' => Participante::factory(),
            'id_meta' => MetaIndicador::factory(),
            'fecha_evaluacion' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'id_colaborador_tutor' => Colaborador::factory(),
            'nombre_instrumento' => fake()->words(2, true),
            'puntaje' => fake()->randomFloat(2, 1, 99),
            'logro_objetivo' => fake()->boolean(),
            'ruta_evaluacion' => 'pruebas/'.fake()->uuid().'.pdf',
            'id_usuario_registro' => User::factory(),
            'fecha_registro' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
        ];
    }
}
