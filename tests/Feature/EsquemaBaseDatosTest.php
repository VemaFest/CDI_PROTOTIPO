<?php

use App\Models\Persona;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DatosPruebaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->usuario = User::where('username', 'test')->firstOrFail();
});

test('el seeder llena todas las tablas y atribuye los registros al usuario de prueba', function () {
    foreach (DatosPruebaSeeder::MODELOS as $modelo) {
        $tabla = (new $modelo)->getTable();

        expect(DB::table($tabla)->count())->toBeGreaterThanOrEqual(DatosPruebaSeeder::REGISTROS, $tabla);
    }

    expect(Persona::where('created_by', '!=', $this->usuario->id_users)->count())->toBe(0)
        ->and(DB::select('PRAGMA foreign_key_check'))->toBeEmpty();
});

test('cada factory crea un registro por sí sola', function () {
    Auth::login($this->usuario);

    foreach (DatosPruebaSeeder::MODELOS as $modelo) {
        expect($modelo::factory()->create()->exists)->toBeTrue($modelo);
    }
});

test('cada relación de los modelos apunta a columnas que existen', function () {
    foreach (DatosPruebaSeeder::MODELOS as $modelo) {
        foreach ((new ReflectionClass($modelo))->getMethods(ReflectionMethod::IS_PUBLIC) as $metodo) {
            $tipo = (string) $metodo->getReturnType();

            if ($metodo->class === $modelo && str_contains($tipo, '\\Relations\\')) {
                $modelo::query()->first()->{$metodo->name}()->get();
            }
        }
    }
})->throwsNoExceptions();

test('actualizar y borrar registran al responsable', function () {
    Auth::login($this->usuario);
    $persona = Persona::factory()->create();

    $persona->update(['telefono' => '9999-0000']);
    $persona->delete();

    expect($persona->fresh())
        ->updated_by->toBe($this->usuario->id_users)
        ->deleted_by->toBe($this->usuario->id_users)
        ->deleted_at->not->toBeNull();
});
