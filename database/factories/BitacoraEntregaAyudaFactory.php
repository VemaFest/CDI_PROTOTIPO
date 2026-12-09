<?php

namespace Database\Factories;

use App\Models\BitacoraEntregaAyuda;
use App\Models\EntregaAyuda;
use App\Models\EstadoEntregaAyuda;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BitacoraEntregaAyuda>
 */
class BitacoraEntregaAyudaFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_entrega' => EntregaAyuda::factory(),
            'id_estado_anterior' => null,
            'id_estado_nuevo' => fn () => EstadoEntregaAyuda::query()->inRandomOrder()->value('id_estado_entrega_ayuda') ?? EstadoEntregaAyuda::factory(),
            'fecha_cambio' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario' => User::factory(),
            'observaciones' => fake()->sentence(),
        ];
    }
}
