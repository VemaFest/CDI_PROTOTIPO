<?php

namespace Database\Factories;

use App\Models\Colaborador;
use App\Models\EventoRecorrido;
use App\Models\Recorrido;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<EventoRecorrido>
 */
class EventoRecorridoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_evento' => (string) Str::uuid7(),
            'id_recorrido' => Recorrido::factory(),
            'tipo' => 'INICIO',
            'id_parada' => null,
            'id_colaborador_tutor' => Colaborador::factory(),
            'capturado_en' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'recibido_en' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
        ];
    }
}
