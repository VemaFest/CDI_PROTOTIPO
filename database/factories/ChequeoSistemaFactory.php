<?php

namespace Database\Factories;

use App\Models\ChequeoMedico;
use App\Models\ChequeoSistema;
use App\Models\SistemaCorporal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ChequeoSistema>
 */
class ChequeoSistemaFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_chequeo' => ChequeoMedico::factory(),
            'id_sistema' => fn () => SistemaCorporal::query()->inRandomOrder()->value('id_sistema') ?? SistemaCorporal::factory(),
        ];
    }
}
