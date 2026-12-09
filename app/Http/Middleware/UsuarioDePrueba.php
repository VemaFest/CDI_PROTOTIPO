<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * El prototipo no tiene inicio de sesión: en local actúa como el usuario «test» del seeder.
 * Fuera de local las pantallas con datos de participantes quedan cerradas.
 *
 * shortcut: sin autenticación real; reemplazar por «auth» y un login antes de publicar.
 */
class UsuarioDePrueba
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guest()) {
            abort_unless(app()->environment('local', 'testing'), 403, 'Se requiere iniciar sesión.');

            $usuario = User::where('username', 'test')->first();
            abort_if($usuario === null, 503, 'Falta el usuario de prueba: ejecute php artisan db:seed.');

            Auth::setUser($usuario);
        }

        return $next($request);
    }
}
