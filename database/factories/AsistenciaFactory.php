<?php

namespace Database\Factories;

use App\Models\Asistencia;
use App\Models\Colaborador;
use App\Models\EstadoAsistencia;
use App\Models\Participante;
use App\Models\SesionSeccion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Asistencia>
 */
class AsistenciaFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_sesion' => fn () => SesionSeccion::factory()->create()->id_sesion,
            'id_participante' => Participante::factory(),
            'id_seccion_registro' => fn (array $atributos) => SesionSeccion::where('id_sesion', $atributos['id_sesion'])->value('id_seccion'),
            'id_estado_asistencia' => fn () => EstadoAsistencia::query()->inRandomOrder()->value('id_estado_asistencia') ?? EstadoAsistencia::factory(),
            'modalidad' => fake()->randomElement(['ORDINARIA', 'REPOSICION']),
            'id_colaborador_tutor' => Colaborador::factory(),
            'fecha_captura' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'fecha_correccion' => null,
            'id_colaborador_corrige' => null,
        ];
    }
}
