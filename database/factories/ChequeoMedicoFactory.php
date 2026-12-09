<?php

namespace Database\Factories;

use App\Models\ChequeoMedico;
use App\Models\Participante;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ChequeoMedico>
 */
class ChequeoMedicoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_participante' => Participante::factory(),
            'fecha_revision' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'version_formulario' => 'BL-006-03',
            'id_usuario_registro' => User::factory(),
            'fecha_registro' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'peso_kg' => 25.5,
            'estatura_cm' => 120,
            'perimetro_cefalico_cm' => fake()->randomFloat(1, 1, 99),
            'estatus_desnutricion' => fake()->randomElement(['NO', 'LEVE', 'MODERADO', 'GRAVE']),
            'temperatura_c' => 36.6,
            'pulso' => fake()->numberBetween(1, 60),
            'respiracion' => fake()->numberBetween(1, 60),
            'presion_sistolica' => 100,
            'presion_diastolica' => 65,
            'comentarios_signos' => fake()->sentence(),
            'vitamina_a_ultima_dosis' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'desparasitacion_ultima_dosis' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'vacunas_infantiles_completas' => fake()->boolean(),
            'otras_inmunizaciones' => fake()->sentence(),
            'historia_medica' => fake()->sentence(),
            'hallazgos_importantes' => fake()->sentence(),
            'diagnostico' => fake()->sentence(),
            'codigo_cie' => strtoupper(fake()->lexify('????')),
            'terapia_recomendacion' => fake()->sentence(),
            'examinador_nombre' => fake()->words(2, true),
            'examinador_credenciales' => fake()->text(40),
            'examinador_fecha' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'id_usuario_firma' => null,
            'ruta_firma_insertada' => null,
            'firmado_en' => null,
        ];
    }
}
