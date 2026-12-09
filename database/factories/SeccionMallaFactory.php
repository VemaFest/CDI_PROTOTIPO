<?php

namespace Database\Factories;

use App\Models\MallaCurricular;
use App\Models\Seccion;
use App\Models\SeccionMalla;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SeccionMalla>
 */
class SeccionMallaFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_seccion' => Seccion::factory(),
            'id_malla' => MallaCurricular::factory(),
        ];
    }
}
