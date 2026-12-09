<?php

namespace Database\Factories;

use App\Models\CasoProteccion;
use App\Models\EstadoCasoProteccion;
use App\Models\Participante;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CasoProteccion>
 */
class CasoProteccionFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_participante' => Participante::factory(),
            'fecha_caso' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'situacion' => fake()->sentence(),
            'acciones' => fake()->sentence(),
            'id_estado_caso_proteccion' => fn () => EstadoCasoProteccion::query()->inRandomOrder()->value('id_estado_caso_proteccion') ?? EstadoCasoProteccion::factory(),
            'id_usuario_responsable' => User::factory(),
        ];
    }
}
