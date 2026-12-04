<?php

namespace App\Models;

/**
 * Datos de ejemplo del grupo «Organización y actividades» (procesos 05 a 08), solo lectura.
 *
 * shortcut: constantes en memoria sin persistencia; pasar a Eloquent cuando el prototipo use base de datos.
 */
class Organizacion
{
    /**
     * Programa → grupo → sección → participantes (proceso 05).
     *
     * @return list<array{programa: string, grupo: string, seccion: string, tutor: string, participantes: int, capacidad: int}>
     */
    public static function secciones(): array
    {
        return [
            ['programa' => 'Programa de ejemplo A', 'grupo' => 'Grupo 1', 'seccion' => 'Sección A', 'tutor' => 'Tutor de ejemplo 1', 'participantes' => 12, 'capacidad' => 12],
            ['programa' => 'Programa de ejemplo A', 'grupo' => 'Grupo 1', 'seccion' => 'Sección B', 'tutor' => 'Tutor de ejemplo 2', 'participantes' => 8, 'capacidad' => 12],
            ['programa' => 'Programa de ejemplo A', 'grupo' => 'Grupo 2', 'seccion' => 'Sección A', 'tutor' => 'Tutor de ejemplo 3', 'participantes' => 10, 'capacidad' => 12],
            ['programa' => 'Programa de ejemplo B', 'grupo' => 'Grupo 3', 'seccion' => 'Sección A', 'tutor' => 'Tutor de ejemplo 4', 'participantes' => 5, 'capacidad' => 12],
        ];
    }

    /**
     * Sesiones de la malla curricular (proceso 06).
     *
     * @return list<array{fecha: string, hora: string, actividad: string, grupo: string, responsable: string}>
     */
    public static function sesiones(): array
    {
        return [
            ['fecha' => '07/12/2026', 'hora' => '08:00', 'actividad' => 'Lección de ejemplo 1', 'grupo' => 'Grupo 1', 'responsable' => 'Tutor de ejemplo 1'],
            ['fecha' => '07/12/2026', 'hora' => '10:00', 'actividad' => 'Actividad de ejemplo 2', 'grupo' => 'Grupo 2', 'responsable' => 'Tutor de ejemplo 3'],
            ['fecha' => '09/12/2026', 'hora' => '08:00', 'actividad' => 'Lección de ejemplo 3', 'grupo' => 'Grupo 1', 'responsable' => 'Tutor de ejemplo 2'],
            ['fecha' => '11/12/2026', 'hora' => '09:00', 'actividad' => 'Actividad de ejemplo 4', 'grupo' => 'Grupo 3', 'responsable' => 'Tutor de ejemplo 4'],
        ];
    }

    /**
     * Asistencia de la sesión de ejemplo (proceso 07); estado: presente, ausente o justificado.
     *
     * @return list<array{participante: string, estado: string}>
     */
    public static function asistencia(): array
    {
        $estados = ['presente', 'presente', 'ausente', 'presente', 'justificado', 'presente'];

        return array_map(
            fn (string $estado, int $i): array => ['participante' => 'Participante de ejemplo '.($i + 1), 'estado' => $estado],
            $estados,
            array_keys($estados),
        );
    }

    /**
     * Paradas de la ruta de ejemplo (proceso 08); estado: pasado, en curso o pendiente.
     *
     * @return list<array{orden: int, parada: string, hora: string, estado: string}>
     */
    public static function paradas(): array
    {
        $estados = ['pasado', 'pasado', 'en curso', 'pendiente', 'pendiente'];

        return array_map(
            fn (string $estado, int $i): array => ['orden' => $i + 1, 'parada' => 'Parada de ejemplo '.($i + 1), 'hora' => sprintf('06:%02d', 30 + 8 * $i), 'estado' => $estado],
            $estados,
            array_keys($estados),
        );
    }
}
