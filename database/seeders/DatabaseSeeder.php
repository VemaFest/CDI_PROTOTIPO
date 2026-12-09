<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use LogicException;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * No usar WithoutModelEvents: ModelBase registra created_by en los eventos.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new LogicException('Los datos de prueba no se siembran en producción.');
        }

        $clave = env('SEED_USER_PASSWORD') ?: Str::password(16, symbols: false);

        $usuario = User::factory()->create([
            'name' => 'Test User',
            'username' => 'test',
            'email' => 'test@example.com',
            'password' => $clave,
        ]);
        // Es el primer usuario: no existe otro autor, así que se atribuye a sí mismo.
        $usuario->forceFill(['created_by' => $usuario->getKey()])->saveQuietly();

        Auth::setUser($usuario);

        try {
            $this->call([CatalogoSeeder::class, DatosPruebaSeeder::class, IngresoSeeder::class]);
        } finally {
            Auth::forgetGuards();
        }

        $this->command?->info("Usuario de prueba: test@example.com · contraseña: $clave");
    }
}
