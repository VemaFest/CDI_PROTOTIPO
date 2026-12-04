<?php

namespace App\Models;

/**
 * Datos de ejemplo del grupo «Servicios y seguimiento» (procesos 09 a 17), solo lectura.
 *
 * Una celda es texto o un estado `[tipo, texto]` (tipo: exito, advertencia, error, informacion, neutral).
 *
 * shortcut: constantes en memoria sin persistencia; pasar a Eloquent cuando el prototipo use base de datos.
 */
class Servicios
{
    /**
     * @return array{grupo?: string, proceso: string, titulo: string, secciones: list<array{titulo: string, nota?: string, totales?: array<string, int|string>, columnas: list<string>, filas: list<list<string|array{0: string, 1: string}>>}>}|null
     */
    public static function pantalla(string $clave): ?array
    {
        return self::pantallas()[$clave] ?? null;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private static function pantallas(): array
    {
        $p = fn (int $n): string => 'Participante de ejemplo '.$n;

        return [
            'familia' => ['proceso' => '09', 'titulo' => 'Actualización familiar', 'secciones' => [
                [
                    'titulo' => 'Revisión familiar',
                    'nota' => 'Aviso y contador de fichas familiares que ya deben revisarse. Datos de ejemplo.',
                    'totales' => ['Vigentes' => 18, 'Por revisar' => 5, 'Vencidas' => 2],
                    'columnas' => ['Participante', 'Última actualización', 'Revisión'],
                    'filas' => [
                        [$p(1), '15/03/2026', ['exito', 'Vigente']],
                        [$p(2), '02/08/2025', ['error', 'Vencida · actualizar ficha']],
                        [$p(3), '20/06/2026', ['advertencia', 'Por revisar']],
                    ],
                ],
                [
                    'titulo' => 'Alertas por rango de edad',
                    'columnas' => ['Rango de edad', 'Participantes', 'Alerta'],
                    'filas' => [
                        ['3 a 5 años', '4', ['neutral', 'Sin alertas']],
                        ['6 a 11 años', '12', ['advertencia', '3 próximos a cambiar de rango']],
                        ['12 a 17 años', '9', ['informacion', '1 próximo a cumplir la edad máxima']],
                    ],
                ],
            ]],
            'cocina' => ['proceso' => '10', 'titulo' => 'Cocina y merienda', 'secciones' => [[
                'titulo' => 'Raciones del día',
                'nota' => 'Las raciones previstas salen de la asistencia esperada; se registran los platos servidos. Datos de ejemplo.',
                'totales' => ['Previstas' => 25, 'Servidas' => 23],
                'columnas' => ['Comida', 'Previstas', 'Servidas', 'Estado'],
                'filas' => [
                    ['Desayuno', '25', '25', ['exito', 'Completo']],
                    ['Almuerzo', '25', '23', ['advertencia', '2 sin servir']],
                    ['Merienda', '25', '—', ['neutral', 'Pendiente de registro']],
                ],
            ]]],
            'salud' => ['proceso' => '11', 'titulo' => 'Salud, bienestar y protección', 'secciones' => [[
                'titulo' => 'Seguimientos pendientes',
                'nota' => 'Chequeos y atenciones registrados en la ficha digital. Datos de ejemplo.',
                'columnas' => ['Participante', 'Tipo', 'Última atención', 'Estado'],
                'filas' => [
                    [$p(1), 'Chequeo médico', '10/10/2026', ['exito', 'Al día']],
                    [$p(2), 'Atención de salud', '25/11/2026', ['advertencia', 'Seguimiento pendiente']],
                    [$p(3), 'Protección', '01/12/2026', ['informacion', 'En seguimiento']],
                ],
            ]]],
            'reembolsos' => ['proceso' => '12', 'titulo' => 'Apoyo médico y reembolsos', 'secciones' => [[
                'titulo' => 'Solicitudes de reembolso',
                'nota' => 'Recorrido de cada solicitud: registro, envío a Compassion, respuesta y entrega del cheque al cuidador. Datos de ejemplo.',
                'columnas' => ['Solicitud', 'Participante', 'Registro', 'Envío a Compassion', 'Respuesta', 'Cheque entregado'],
                'filas' => [
                    ['Solicitud de ejemplo 1', $p(1), ['exito', 'Hecho'], ['exito', 'Hecho'], ['exito', 'Hecho'], ['exito', 'Hecho']],
                    ['Solicitud de ejemplo 2', $p(2), ['exito', 'Hecho'], ['exito', 'Hecho'], ['advertencia', 'Esperando'], ['neutral', 'Pendiente']],
                    ['Solicitud de ejemplo 3', $p(3), ['exito', 'Hecho'], ['neutral', 'Pendiente'], ['neutral', 'Pendiente'], ['neutral', 'Pendiente']],
                ],
            ]]],
            'ayudas' => ['proceso' => '13', 'titulo' => 'Kits y otras ayudas', 'secciones' => [[
                'titulo' => 'Distribución de ayudas',
                'nota' => 'Entregas planificadas, realizadas y pendientes. Datos de ejemplo.',
                'totales' => ['Entregadas' => 14, 'Pendientes' => 11],
                'columnas' => ['Ayuda', 'Participante', 'Fecha planificada', 'Estado'],
                'filas' => [
                    ['Kit de ejemplo 1', $p(1), '05/12/2026', ['exito', 'Entregada']],
                    ['Kit de ejemplo 1', $p(2), '05/12/2026', ['advertencia', 'Pendiente']],
                    ['Ayuda de ejemplo 2', $p(3), '12/12/2026', ['neutral', 'Planificada']],
                ],
            ]]],
            'patrocinio' => ['proceso' => '14', 'titulo' => 'Patrocinio, cartas y regalos', 'secciones' => [
                [
                    'titulo' => 'Patrocinio del participante',
                    'columnas' => ['Participante', 'Patrocinio', 'Cartas', 'Regalos'],
                    'filas' => [
                        [$p(1), ['exito', 'Patrocinado'], '3', '1'],
                        [$p(2), ['neutral', 'Sin patrocinador'], '0', '0'],
                    ],
                ],
                [
                    'titulo' => 'Historial de cartas y regalos',
                    'nota' => 'Datos de ejemplo; los movimientos no se guardan.',
                    'columnas' => ['Fecha', 'Participante', 'Movimiento', 'Estado'],
                    'filas' => [
                        ['20/11/2026', $p(1), 'Carta recibida', ['informacion', 'Por responder']],
                        ['28/11/2026', $p(1), 'Carta enviada', ['exito', 'Enviada']],
                        ['01/12/2026', $p(1), 'Regalo recibido', ['advertencia', 'Pendiente de entrega']],
                    ],
                ],
            ]],
            'iglesia' => ['proceso' => '15', 'titulo' => 'Iglesia y comunidad', 'secciones' => [[
                'titulo' => 'Participación en actividades',
                'nota' => 'Listado de participación y verificación de firmas. Datos de ejemplo.',
                'columnas' => ['Fecha', 'Actividad', 'Participantes', 'Firmas'],
                'filas' => [
                    ['29/11/2026', 'Actividad de ejemplo 1', '20', ['exito', 'Verificadas']],
                    ['06/12/2026', 'Actividad de ejemplo 2', '—', ['neutral', 'Listado por preparar']],
                    ['13/12/2026', 'Actividad de ejemplo 3', '—', ['neutral', 'Listado por preparar']],
                ],
            ]]],
            'seguimiento' => ['proceso' => '16', 'titulo' => 'Seguimiento individual', 'secciones' => [[
                'titulo' => 'Casos',
                'nota' => 'Caso, apoyo acordado, revisiones y cierre. Datos de ejemplo.',
                'columnas' => ['Caso', 'Participante', 'Apoyo acordado', 'Última revisión', 'Estado'],
                'filas' => [
                    ['Caso de ejemplo 1', $p(1), 'Apoyo de ejemplo A', '27/11/2026', ['informacion', 'Abierto']],
                    ['Caso de ejemplo 2', $p(2), 'Apoyo de ejemplo B', '03/12/2026', ['advertencia', 'En revisión']],
                    ['Caso de ejemplo 3', $p(3), 'Apoyo de ejemplo C', '10/10/2026', ['exito', 'Cerrado']],
                ],
            ]]],
            'resultados' => ['proceso' => '17', 'titulo' => 'Medición de resultados', 'secciones' => [
                [
                    'titulo' => 'Indicador del período',
                    'nota' => 'Indicador, meta y avance. Datos de ejemplo.',
                    'totales' => ['Meta' => '80 %', 'Avance' => '72 %'],
                    'columnas' => ['Indicador', 'Meta', 'Avance', 'Estado'],
                    'filas' => [['Indicador de ejemplo', '80 %', '72 %', ['advertencia', 'Por debajo de la meta']]],
                ],
                [
                    'titulo' => 'Historial individual',
                    'columnas' => ['Participante', 'Evaluación', 'Resultado', 'Reconocimiento'],
                    'filas' => [
                        [$p(1), 'Evaluación de ejemplo 1', '85 %', ['exito', 'Registrado']],
                        [$p(2), 'Evaluación de ejemplo 1', '70 %', ['neutral', 'Sin reconocimiento']],
                    ],
                ],
            ]],
            'continuidad' => ['grupo' => 'Cierre', 'proceso' => '18', 'titulo' => 'Continuidad, baja o graduación', 'secciones' => [
                [
                    'titulo' => 'Resoluciones del padrón',
                    'nota' => 'Resolución del Director por participante. Datos de ejemplo; no se guardan.',
                    'totales' => ['Vigentes' => 22, 'Bajas' => 1, 'Graduados' => 2],
                    'columnas' => ['Participante', 'Resolución', 'Fecha', 'Estado'],
                    'filas' => [
                        [$p(1), 'Continuidad', '01/12/2026', ['exito', 'Registrada']],
                        [$p(2), 'Baja', '28/11/2026', ['error', 'Registrada']],
                        [$p(3), 'Graduación', '—', ['advertencia', 'Pendiente de resolución']],
                    ],
                ],
                [
                    'titulo' => 'Proyección del siguiente ciclo',
                    'columnas' => ['Concepto', 'Cantidad'],
                    'filas' => [['Participantes que continúan', '22'], ['Cupos que se liberan', '3']],
                ],
            ]],
            'cierre' => ['grupo' => 'Cierre', 'proceso' => '19', 'titulo' => 'Cierre anual y rendición de cuentas', 'secciones' => [
                [
                    'titulo' => 'Cierre anual 2026',
                    'nota' => 'Preparación, revisión del informe y aprobación del Director. Datos de ejemplo.',
                    'columnas' => ['Paso', 'Responsable', 'Estado'],
                    'filas' => [
                        ['Preparar cierre', 'Responsable de cierre', ['exito', 'Hecho']],
                        ['Revisar informe', 'Revisor autorizado', ['advertencia', 'En revisión']],
                        ['Aprobar cierre', 'Director', ['neutral', 'Pendiente']],
                    ],
                ],
                [
                    'titulo' => 'Historial de cierres',
                    'columnas' => ['Año', 'Aprobado', 'Estado'],
                    'filas' => [['2025', '20/12/2025', ['exito', 'Aprobado']]],
                ],
            ]],
        ];
    }
}
