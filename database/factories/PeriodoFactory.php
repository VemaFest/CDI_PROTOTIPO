<?php

namespace Database\Factories;

use App\Models\Periodo;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Periodo>
 */
class PeriodoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'fecha_inicio' => fake()->unique()->numberBetween(1900, 2020).'-07-01',
            'fecha_fin' => fn (array $atributos) => Carbon::parse($atributos['fecha_inicio'])->addYear()->subDay()->toDateString(),
        ];
    }
}
