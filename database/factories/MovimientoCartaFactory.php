<?php

namespace Database\Factories;

use App\Models\Carta;
use App\Models\MovimientoCarta;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MovimientoCarta>
 */
class MovimientoCartaFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_carta' => Carta::factory(),
            'etapa' => fake()->randomElement(['RECIBIDA', 'PREPARADA', 'ENVIADA', 'ENTREGADA']),
            'fecha_movimiento' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'id_usuario_registro' => User::factory(),
        ];
    }
}
