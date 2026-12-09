<?php

namespace Database\Factories;

use App\Models\Aviso;
use App\Models\EstadoAviso;
use App\Models\Participante;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Aviso>
 */
class AvisoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_participante' => Participante::factory(),
            'motivo' => 'CAMBIO_FAMILIAR',
            'id_revision' => null,
            'id_asignacion' => null,
            'descripcion' => fake()->sentence(),
            'fecha_emision' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_estado_aviso' => fn () => EstadoAviso::query()->inRandomOrder()->value('id_estado_aviso') ?? EstadoAviso::factory(),
            'fecha_resolucion' => null,
        ];
    }
}
