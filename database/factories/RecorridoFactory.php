<?php

namespace Database\Factories;

use App\Models\Colaborador;
use App\Models\EstadoRecorrido;
use App\Models\Recorrido;
use App\Models\Ruta;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Recorrido>
 */
class RecorridoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_ruta' => Ruta::factory(),
            'fecha' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'sentido' => fake()->randomElement(['IDA', 'REGRESO']),
            'id_colaborador_conductor' => Colaborador::factory(),
            'id_colaborador_tutor' => Colaborador::factory(),
            'id_estado_recorrido' => fn () => EstadoRecorrido::query()->inRandomOrder()->value('id_estado_recorrido') ?? EstadoRecorrido::factory(),
            'id_usuario_registro' => User::factory(),
        ];
    }
}
