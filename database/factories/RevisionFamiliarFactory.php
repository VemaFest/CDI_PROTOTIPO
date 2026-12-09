<?php

namespace Database\Factories;

use App\Models\Participante;
use App\Models\RevisionFamiliar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RevisionFamiliar>
 */
class RevisionFamiliarFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_participante' => Participante::factory(),
            'fecha_base' => '2026-01-15',
            'fecha_programada' => '2027-07-15',
            'id_ficha' => null,
        ];
    }
}
