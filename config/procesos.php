<?php

/** Los 19 procesos de PRODUCT.md por etapa, y la ruta de los que ya tienen pantalla. */
return [
    'grupos' => [
        'Ingreso' => [
            '01' => 'Recepción de solicitudes',
            '02' => 'Entrevista y ficha PPI',
            '03' => 'Envío del PPI y respuesta de Compassion',
            '04' => 'Matrícula',
        ],
        'Organización y actividades' => [
            '05' => 'Programas, grupos y secciones',
            '06' => 'Programación de actividades',
            '07' => 'Asistencia',
            '08' => 'Transporte',
        ],
        'Servicios y seguimiento' => [
            '09' => 'Actualización familiar',
            '10' => 'Cocina y merienda',
            '11' => 'Salud, bienestar y protección',
            '12' => 'Apoyo médico y reembolsos',
            '13' => 'Kits y otras ayudas',
            '14' => 'Patrocinio, cartas y regalos',
            '15' => 'Iglesia y comunidad',
            '16' => 'Seguimiento individual',
            '17' => 'Medición de resultados',
        ],
        'Cierre' => [
            '18' => 'Continuidad, baja o graduación',
            '19' => 'Cierre anual y rendición de cuentas',
        ],
    ],
    'rutas' => [
        '01' => 'solicitudes.index',
        '02' => 'entrevistas.index',
        '03' => 'ppi.index',
        '04' => 'matricula.index',
        '05' => 'programas.index',
        '06' => 'actividades.index',
        '07' => 'asistencia.index',
        '08' => 'transporte.index',
        '09' => 'familia.index',
        '10' => 'cocina.index',
        '11' => 'salud.index',
        '12' => 'reembolsos.index',
        '13' => 'ayudas.index',
        '14' => 'patrocinio.index',
        '15' => 'iglesia.index',
        '16' => 'seguimiento.index',
        '17' => 'resultados.index',
        '18' => 'continuidad.index',
        '19' => 'cierre.index',
    ],
];
