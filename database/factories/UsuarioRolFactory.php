<?php

namespace Database\Factories;

use App\Models\Rol;
use App\Models\User;
use App\Models\UsuarioRol;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UsuarioRol>
 */
class UsuarioRolFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'id_usuario' => User::factory(),
            'id_rol' => Rol::factory(),
            'asignado_en' => fake()->dateTimeBetween('2026-01-01', '2026-10-31')->format('Y-m-d H:i:s'),
            'id_usuario_asigna' => User::factory(),
            'revocado_en' => null,
            'id_usuario_revoca' => null,
        ];
    }
}
