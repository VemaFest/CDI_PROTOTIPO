<?php

namespace Database\Factories;

use App\Models\Colaborador;
use App\Models\Convocatoria;
use App\Models\EstadoConvocatoria;
use App\Models\Periodo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Convocatoria>
 */
class ConvocatoriaFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_periodo' => Periodo::factory(),
            'fecha_apertura' => '2026-01-15',
            'fecha_cierre' => '2026-03-15',
            'cupo_ingreso' => 25,
            'id_estado_convocatoria' => fn () => EstadoConvocatoria::query()->inRandomOrder()->value('id_estado_convocatoria') ?? EstadoConvocatoria::factory(),
            'id_colaborador_apertura' => Colaborador::factory(),
        ];
    }
}
