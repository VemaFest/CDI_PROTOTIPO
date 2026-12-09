<?php

namespace Database\Factories;

use App\Models\Hogar;
use App\Models\Parentesco;
use App\Models\Persona;
use App\Models\VinculoFamiliar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VinculoFamiliar>
 */
class VinculoFamiliarFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_candidato' => Persona::factory(),
            'vigente_desde' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_hogar' => Hogar::factory(),
            'id_cuidador' => Persona::factory(),
            'id_parentesco' => fn () => Parentesco::query()->inRandomOrder()->value('id_parentesco') ?? Parentesco::factory(),
            'vigente_hasta' => null,
            'motivo_cambio' => null,
        ];
    }
}
