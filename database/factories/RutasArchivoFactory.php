<?php

namespace Database\Factories;

use App\Models\Entrevista;
use App\Models\RutasArchivo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RutasArchivo>
 */
class RutasArchivoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_solicitud' => Entrevista::factory(),
            'foto_participante' => 'pruebas/'.fake()->uuid().'.pdf',
            'archivo_ppi' => 'pruebas/'.fake()->uuid().'.pdf',
            'foto_vivienda' => 'pruebas/'.fake()->uuid().'.pdf',
            'carga_foto_participante_en' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'carga_archivo_ppi_en' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'carga_foto_vivienda_en' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
        ];
    }
}
