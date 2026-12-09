<?php

namespace Database\Factories;

use App\Models\ActividadComunitaria;
use App\Models\Colaborador;
use App\Models\ResponsableActividad;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ResponsableActividad>
 */
class ResponsableActividadFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_actividad' => ActividadComunitaria::factory(),
            'id_colaborador_responsable' => Colaborador::factory(),
        ];
    }
}
