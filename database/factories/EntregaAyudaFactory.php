<?php

namespace Database\Factories;

use App\Models\DistribucionAyuda;
use App\Models\EntregaAyuda;
use App\Models\EstadoEntregaAyuda;
use App\Models\Participante;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EntregaAyuda>
 */
class EntregaAyudaFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_distribucion' => DistribucionAyuda::factory(),
            'id_participante' => Participante::factory(),
            'id_estado_entrega_ayuda' => fn () => EstadoEntregaAyuda::query()->inRandomOrder()->value('id_estado_entrega_ayuda') ?? EstadoEntregaAyuda::factory(),
            'cantidad_prevista' => fake()->numberBetween(1, 60),
            'cantidad_entregada' => fake()->numberBetween(1, 60),
            'fecha_entrega' => '2026-11-30',
            'firma_verificada' => false,
            'fecha_verificacion' => null,
            'id_usuario_registro' => User::factory(),
            'id_usuario_verificacion' => null,
        ];
    }
}
