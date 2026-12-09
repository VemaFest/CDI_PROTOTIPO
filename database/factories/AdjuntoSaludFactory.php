<?php

namespace Database\Factories;

use App\Models\AdjuntoSalud;
use App\Models\ChequeoMedico;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AdjuntoSalud>
 */
class AdjuntoSaludFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_chequeo' => ChequeoMedico::factory(),
            'id_prueba' => null,
            'id_atencion' => null,
            'id_caso' => null,
            'nombre' => fake()->words(2, true),
            'ruta_archivo' => 'pruebas/'.fake()->uuid().'.pdf',
            'fecha_carga' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario_carga' => User::factory(),
        ];
    }
}
