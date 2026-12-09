<?php

namespace Database\Factories;

use App\Models\Modulo;
use App\Models\Permiso;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Permiso>
 */
class PermisoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_modulo' => Modulo::factory(),
            'operacion' => fake()->randomElement(['CONSULTAR', 'REGISTRAR', 'MODIFICAR', 'REVISAR', 'APROBAR', 'IMPRIMIR', 'DESCARGAR']),
            'descripcion' => fake()->sentence(),
        ];
    }
}
