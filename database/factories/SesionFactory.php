<?php

namespace Database\Factories;

use App\Models\Colaborador;
use App\Models\EstadoSesion;
use App\Models\Periodo;
use App\Models\Sesion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sesion>
 */
class SesionFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_periodo' => Periodo::factory(),
            'id_contenido' => null,
            'fecha_sesion' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'hora_inicio' => '08:00:00',
            'hora_fin' => '10:00:00',
            'id_colaborador_responsable' => null,
            'id_estado_sesion' => fn () => EstadoSesion::query()->inRandomOrder()->value('id_estado_sesion') ?? EstadoSesion::factory(),
            'fecha_registro' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_colaborador_programa' => Colaborador::factory(),
        ];
    }
}
