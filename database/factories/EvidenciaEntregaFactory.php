<?php

namespace Database\Factories;

use App\Models\EvidenciaEntrega;
use App\Models\Regalo;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EvidenciaEntrega>
 */
class EvidenciaEntregaFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_regalo' => Regalo::factory(),
            'ruta_foto' => 'pruebas/'.fake()->uuid().'.pdf',
            'fecha_carga' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario_carga' => User::factory(),
        ];
    }
}
