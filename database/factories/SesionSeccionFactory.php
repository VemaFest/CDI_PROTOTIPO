<?php

namespace Database\Factories;

use App\Models\Seccion;
use App\Models\Sesion;
use App\Models\SesionSeccion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SesionSeccion>
 */
class SesionSeccionFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_sesion' => Sesion::factory(),
            'id_seccion' => Seccion::factory(),
        ];
    }
}
