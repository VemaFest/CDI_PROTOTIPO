<?php

namespace Database\Factories;

use App\Models\ContenidoCurricular;
use App\Models\RecursoContenido;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RecursoContenido>
 */
class RecursoContenidoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_contenido' => ContenidoCurricular::factory(),
            'tipo' => 'ARCHIVO',
            'nombre' => fake()->words(2, true),
            'descripcion' => fake()->sentence(),
            'ruta_archivo' => 'pruebas/'.fake()->uuid().'.pdf',
            'cantidad' => null,
            'unidad_medida' => null,
        ];
    }
}
