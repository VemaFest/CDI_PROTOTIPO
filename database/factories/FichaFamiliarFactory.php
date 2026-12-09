<?php

namespace Database\Factories;

use App\Models\EstadoFichaFamiliar;
use App\Models\FichaFamiliar;
use App\Models\Participante;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FichaFamiliar>
 */
class FichaFamiliarFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_participante' => Participante::factory(),
            'id_estado_ficha_familiar' => fn () => EstadoFichaFamiliar::query()->inRandomOrder()->value('id_estado_ficha_familiar') ?? EstadoFichaFamiliar::factory(),
            'fecha_registro' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'fecha_actualizacion' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d'),
            'id_usuario_registro' => User::factory(),
            'nombre_preferido' => fake()->words(2, true),
            'direccion_actual' => fake()->address(),
            'grado_escolar' => fake()->text(40),
            'asignatura_favorita' => fake()->text(40),
            'peso_kg' => fake()->randomFloat(2, 1, 99),
            'talla_cm' => fake()->randomFloat(1, 1, 99),
            'afiliacion_religiosa' => fake()->text(40),
            'confiesa_jesus' => fake()->boolean(),
            'comentarios' => fake()->sentence(),
        ];
    }
}
