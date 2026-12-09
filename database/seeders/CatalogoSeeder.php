<?php

namespace Database\Seeders;

use App\Models\AreaCierre;
use App\Models\EstadoAsignacion;
use App\Models\EstadoAsistencia;
use App\Models\EstadoAviso;
use App\Models\EstadoCasoProteccion;
use App\Models\EstadoCasoSeguimiento;
use App\Models\EstadoCierre;
use App\Models\EstadoConvocatoria;
use App\Models\EstadoCupoSolicitud;
use App\Models\EstadoDecisionReembolso;
use App\Models\EstadoEntregaAyuda;
use App\Models\EstadoEnvioPpi;
use App\Models\EstadoFichaFamiliar;
use App\Models\EstadoParticipante;
use App\Models\EstadoPatrocinio;
use App\Models\EstadoRecorrido;
use App\Models\EstadoRespuestaCompassion;
use App\Models\EstadoSeguimientoSalud;
use App\Models\EstadoSesion;
use App\Models\EstadoSolicitudReembolso;
use App\Models\Modulo;
use App\Models\Parentesco;
use App\Models\Sexo;
use App\Models\SistemaCorporal;
use App\Models\TipoActividad;
use App\Models\TipoAyuda;
use App\Models\Vacuna;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

/**
 * Valores de catálogo propuestos: el DDL solo define los de estado_cierre.
 * Requiere un usuario autenticado (lo asigna DatabaseSeeder) para la auditoría.
 */
class CatalogoSeeder extends Seeder
{
    /** @var array<class-string, list<string>> */
    private const ESTADOS = [
        EstadoConvocatoria::class => ['Abierta', 'Cerrada', 'Anulada'],
        EstadoCupoSolicitud::class => ['Pendiente', 'Seleccionada', 'No seleccionada'],
        EstadoEnvioPpi::class => ['Sin enviar', 'Enviado'],
        EstadoRespuestaCompassion::class => ['Pendiente', 'Aprobado', 'Rechazado'],
        EstadoParticipante::class => ['Activo', 'Baja', 'Graduado'],
        EstadoAsignacion::class => ['Pendiente', 'Vigente', 'Finalizada'],
        EstadoSesion::class => ['Programada', 'Realizada', 'Cancelada'],
        EstadoAsistencia::class => ['Presente', 'Ausente', 'Justificado'],
        EstadoRecorrido::class => ['Programado', 'En curso', 'Finalizado'],
        EstadoFichaFamiliar::class => ['Borrador', 'Completa', 'Revisada'],
        EstadoAviso::class => ['Pendiente', 'Atendido', 'Descartado'],
        EstadoCasoSeguimiento::class => ['Abierto', 'En seguimiento', 'Cerrado'],
        EstadoCasoProteccion::class => ['Abierto', 'En seguimiento', 'Cerrado'],
        EstadoSeguimientoSalud::class => ['Pendiente', 'En seguimiento', 'Cerrado'],
        EstadoSolicitudReembolso::class => ['Recibida', 'Enviada', 'Resuelta', 'Entregada'],
        EstadoDecisionReembolso::class => ['Aprobado', 'Rechazado', 'Devuelto'],
        EstadoEntregaAyuda::class => ['Pendiente', 'Entregada', 'No entregada'],
        EstadoPatrocinio::class => ['Vigente', 'Finalizado', 'Sin patrocinador'],
    ];

    /** @var list<string> Los 19 procesos de PRODUCT.md, en orden. */
    private const PROCESOS = [
        'Recepción de solicitudes', 'Entrevista y ficha PPI', 'Envío del PPI y respuesta de Compassion', 'Matrícula',
        'Asignación a programas, grupos y secciones', 'Programación de actividades', 'Asistencia', 'Transporte',
        'Actualización familiar', 'Cocina y merienda', 'Salud, bienestar y protección', 'Apoyo médico y reembolsos',
        'Kits y ayudas', 'Patrocinio, cartas y regalos', 'Iglesia y comunidad', 'Seguimiento individual',
        'Medición de resultados', 'Continuidad, baja o graduación', 'Cierre anual y rendición de cuentas',
    ];

    public function run(): void
    {
        foreach (self::ESTADOS as $modelo => $nombres) {
            foreach ($nombres as $nombre) {
                $modelo::firstOrCreate(['codigo' => str($nombre)->slug('_')->upper()->value()], ['nombre' => $nombre]);
            }
        }

        // Valores e identificadores fijados por el DDL: reporte_cierre usa el 1 por defecto.
        foreach (['Pendiente', 'En revisión', 'Completo', 'Listo para enviar', 'Enviado'] as $indice => $nombre) {
            EstadoCierre::unguarded(fn () => EstadoCierre::firstOrCreate(['id_estado_cierre' => $indice + 1], ['nombre_estado' => $nombre]));
        }

        $this->sembrar(Sexo::class, 'nombre', ['Femenino', 'Masculino']);
        $this->sembrar(Parentesco::class, 'nombre_parentesco', ['Madre', 'Padre', 'Abuela', 'Abuelo', 'Tía', 'Tío', 'Hermano o hermana', 'Tutor legal']);
        $this->sembrar(TipoActividad::class, 'nombre', ['Culto', 'Jornada comunitaria', 'Capacitación a padres', 'Actividad recreativa']);
        $this->sembrar(TipoAyuda::class, 'nombre', ['Kit escolar', 'Kit de higiene', 'Canasta de alimentos', 'Uniforme']);
        $this->sembrar(SistemaCorporal::class, 'nombre', ['Cardiovascular', 'Respiratorio', 'Digestivo', 'Neurológico', 'Musculoesquelético', 'Genitourinario', 'Piel']);
        $this->sembrar(AreaCierre::class, 'nombre', ['Programa', 'Salud', 'Administración', 'Patrocinio']);

        foreach (['BCG' => 'BCG', 'HB' => 'Hepatitis B', 'PENTA' => 'Pentavalente', 'POLIO' => 'Antipolio', 'SRP' => 'Sarampión, rubéola y paperas', 'DPT' => 'DPT'] as $codigo => $nombre) {
            Vacuna::firstOrCreate(['codigo' => $codigo], ['nombre' => $nombre]);
        }

        foreach (self::PROCESOS as $indice => $nombre) {
            $proceso = $indice + 1;
            Modulo::firstOrCreate(['proceso' => $proceso], ['codigo' => sprintf('P%02d', $proceso), 'nombre' => $nombre]);
        }
    }

    /**
     * @param  class-string<Model>  $modelo
     * @param  list<string>  $nombres
     */
    private function sembrar(string $modelo, string $columna, array $nombres): void
    {
        foreach ($nombres as $nombre) {
            $modelo::firstOrCreate([$columna => $nombre]);
        }
    }
}
