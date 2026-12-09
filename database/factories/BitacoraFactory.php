<?php

namespace Database\Factories;

use App\Models\Bitacora;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Auth;

/**
 * @extends Factory<Bitacora>
 */
class BitacoraFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'tabla' => 'persona',
            'id_registro' => '1',
            'operacion' => 'INSERT',
            'datos_anteriores' => null,
            'datos_nuevos' => null,
            'id_usuario' => fn () => Auth::id(),
            'registrado_en' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
        ];
    }
}
