<?php

namespace Database\Factories;

use App\Models\Entrevista;
use App\Models\Solicitud;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Entrevista>
 */
class EntrevistaFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_solicitud' => Solicitud::factory(),
            'id_anexo' => null,
            'fecha_entrevista' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_cuidador_informante' => null,
            'id_colaborador_entrevistador' => null,
            'version_formulario' => 'Honduras 2019',
            'observaciones' => fake()->sentence(),
        ];
    }
}
