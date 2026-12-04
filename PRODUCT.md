# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Personal del CDI Pan de Vida (HO0702). Roles definidos en los diagramas de casos de uso
(`docs/ISC306_A6_Modelado_UML_CDI_Completo_3.md`):

- Director
- Personal administrativo autorizado
- Colaborador de Recepción
- Encargado del CDI
- Capacitador Curricular
- Tutor y Tutor acompañante
- Personal de Cocina
- Encargada de Comunicaciones
- Encargada de Salud, Médico y Enfermera de apoyo
- Personal autorizado del CDI y Personal autorizado del padrón
- Responsable de cierre y Revisor autorizado

Usan el sistema en dos situaciones:

- **En una computadora de oficina:** trabajo administrativo como matrícula, expedientes y reportes.
- **Desde el celular, en campo:** tutores y personal que registran asistencia, recorridos del bus o entregas.

## Product Purpose

Sistema web de gestión institucional del CDI Pan de Vida. Cubre los 19 procesos del ciclo del participante:

- **Ingreso:** recepción de solicitudes, entrevista y ficha PPI, envío del PPI y respuesta de Compassion, y matrícula.
- **Organización y actividades:** asignación a programas, grupos y secciones; programación de actividades; asistencia; transporte.
- **Servicios y seguimiento:** actualización familiar; cocina y merienda; salud, bienestar y protección; apoyo médico y reembolsos; kits y ayudas; patrocinio, cartas y regalos; iglesia y comunidad; seguimiento individual; medición de resultados.
- **Cierre:** continuidad, baja o graduación; cierre anual y rendición de cuentas.

El proyecto es solo un prototipo académico (ISC-306 Análisis de Requerimientos, UNAH-CURLP). Abarca los
19 procesos, aunque cada uno quede básico.

## Operating Context

- **Conexión:** se asume que hay internet disponible.
- **Relación con Compassion:** el CDI le envía el PPI, solicitudes de reembolso y cartas, y registra sus respuestas.
- **Documentos institucionales:** solicitudes, fichas y expedientes con membrete del CDI.
- **Cupo del período:** 25 participantes por defecto (proceso 01).

## Capabilities and Constraints

- **Stack:** Laravel (PHP 8.5), Blade, Tailwind CSS v4, Vite y Pest.
- **Colores:** se usan solo como tokens por función; el único archivo con valores es
  `resources/css/paleta.css`. La paleta es provisional (Diseño 2) y puede cambiar.
- **Reglas del negocio:** las del proceso 04 están en `docs/lineamientos.md`, sección 5. Las de los demás
  procesos solo existen como objetivos en los diagramas; las reglas detalladas están sin definir.
- **Sin decidir:**
  - criterios de resolución habilitante y de expediente completo;
  - formato y unicidad del código y del correlativo;
  - tratamiento de registros concurrentes.

## Brand Commitments

- **Nombre:** CDI Pan de Vida · HO0702, «Centro de Desarrollo Integral Pan de Vida».
- **Lemas:** «Formando vidas con principios y valores» y «Yo soy el pan de vida», Juan 6:35.
- **Logotipo:** canasta de panes con cruz y dos peces. Conservar proporciones, colores y fondo blanco,
  también en modo oscuro.
- **Lineamientos de identidad:** `docs/lineamientos.md`, recopilados del manual en borrador v0.1, todavía
  no aprobado por el equipo.

## Evidence on Hand

- `docs/Manual_de_identidad_CDI_borrador.md` y `docs/manual_media/`: logotipo, membrete y emblema complementario.
- `docs/ISC306_A6_Modelado_UML_CDI_Completo_3.md` y `docs/uml_media/`: diagramas de los 19 procesos y modelado de CU-04.1.
- No hay datos reales de participantes, métricas ni testimonios. No inventarlos.

## Product Principles

1. **Primero el registro confiable.** Ninguna operación deja registros parciales ni duplicados (RN-03, garantía mínima de CU-04.1).
2. **Cada rol ve su trabajo.** Las pantallas se organizan por el proceso y el actor que lo ejecuta, no por la base de datos.
3. **Lo provisional se puede cambiar.** Paleta, tipografía y reglas no aprobadas quedan aisladas, para cambiarlas sin rehacer pantallas.

## Accessibility & Inclusion

- Contraste WCAG 2.2 AA: 4.5:1 para texto normal y 3:1 para texto grande (manual de identidad, 2.6).
- Los estados deben incluir texto o íconos, además del color.
- Idioma de la interfaz: español.
