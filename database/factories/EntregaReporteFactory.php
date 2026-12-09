<?php

namespace Database\Factories;

use App\Models\EntregaReporte;
use App\Models\ReporteCierre;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EntregaReporte>
 */
class EntregaReporteFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_reporte_cierre' => ReporteCierre::factory(),
            'version' => 1,
            'ruta_archivo' => 'pruebas/'.fake()->uuid().'.pdf',
            'fecha_entrega' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario_entrega' => User::factory(),
        ];
    }
}
