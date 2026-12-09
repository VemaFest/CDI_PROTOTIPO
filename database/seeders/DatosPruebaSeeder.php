<?php

namespace Database\Seeders;

use App\Models\ActividadComunitaria;
use App\Models\AdjuntoSalud;
use App\Models\Anexo;
use App\Models\AplicacionVacuna;
use App\Models\Asignacion;
use App\Models\Asistencia;
use App\Models\Atencion;
use App\Models\Aviso;
use App\Models\Bitacora;
use App\Models\BitacoraAsignacion;
use App\Models\BitacoraAsistencia;
use App\Models\BitacoraAviso;
use App\Models\BitacoraCasoProteccion;
use App\Models\BitacoraCasoSeguimiento;
use App\Models\BitacoraCierre;
use App\Models\BitacoraConvocatoria;
use App\Models\BitacoraEntregaAyuda;
use App\Models\BitacoraEnvioPpi;
use App\Models\BitacoraEstadoBooleano;
use App\Models\BitacoraEventoTramite;
use App\Models\BitacoraFichaFamiliar;
use App\Models\BitacoraParticipante;
use App\Models\BitacoraPatrocinio;
use App\Models\BitacoraRecorrido;
use App\Models\BitacoraRespuestaCompassion;
use App\Models\BitacoraSeguimientoSalud;
use App\Models\BitacoraSesion;
use App\Models\BitacoraSituacionParticipante;
use App\Models\BitacoraSolicitud;
use App\Models\BitacoraSolicitudReembolso;
use App\Models\Carta;
use App\Models\CasoProteccion;
use App\Models\CasoSeguimiento;
use App\Models\ChequeoMedico;
use App\Models\ChequeoSistema;
use App\Models\CierrePeriodo;
use App\Models\Colaborador;
use App\Models\Comunidad;
use App\Models\ContenidoCurricular;
use App\Models\Convocatoria;
use App\Models\DistribucionAyuda;
use App\Models\DocumentoSolicitud;
use App\Models\EntregaAyuda;
use App\Models\EntregaCheque;
use App\Models\EntregaReporte;
use App\Models\Entrevista;
use App\Models\EnvioPpi;
use App\Models\EvaluacionIndividual;
use App\Models\EventoRecorrido;
use App\Models\EventoTramite;
use App\Models\EvidenciaActividad;
use App\Models\EvidenciaEntrega;
use App\Models\EvidenciaSeguimiento;
use App\Models\EvolucionSeguimiento;
use App\Models\ExamenFisico;
use App\Models\FichaFamiliar;
use App\Models\Grupo;
use App\Models\Hogar;
use App\Models\HorarioSeccion;
use App\Models\Indicador;
use App\Models\InteresTarea;
use App\Models\MallaCurricular;
use App\Models\MetaIndicador;
use App\Models\MiembroHogar;
use App\Models\MovimientoCarta;
use App\Models\ParadaRuta;
use App\Models\ParticipacionActividad;
use App\Models\Participante;
use App\Models\Patrocinador;
use App\Models\Patrocinio;
use App\Models\Periodo;
use App\Models\Permiso;
use App\Models\Persona;
use App\Models\Programa;
use App\Models\PruebaLaboratorio;
use App\Models\Reconocimiento;
use App\Models\Recorrido;
use App\Models\RecursoContenido;
use App\Models\Regalo;
use App\Models\RegistroRacion;
use App\Models\ReporteCierre;
use App\Models\ResponsableActividad;
use App\Models\RespuestaCompassion;
use App\Models\RevisionFamiliar;
use App\Models\RevisionSeguimiento;
use App\Models\Rol;
use App\Models\RolPermiso;
use App\Models\Ruta;
use App\Models\RutasArchivo;
use App\Models\Seccion;
use App\Models\SeccionMalla;
use App\Models\SeguimientoSalud;
use App\Models\Sesion;
use App\Models\SesionSeccion;
use App\Models\SituacionPadres;
use App\Models\SituacionParticipante;
use App\Models\Solicitud;
use App\Models\SolicitudReembolso;
use App\Models\TipoReporte;
use App\Models\TutorSeccion;
use App\Models\User;
use App\Models\UsuarioRol;
use App\Models\VinculoFamiliar;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Datos de prueba para las tablas que no son catálogo.
 *
 * El registro número i de cada tabla apunta al registro número i de sus tablas padre. Así los UNIQUE
 * no chocan y las FK compuestas quedan coherentes (el participante i es el candidato i).
 */
class DatosPruebaSeeder extends Seeder
{
    public const REGISTROS = 10;

    /** En orden de dependencias. */
    public const MODELOS = [
        Periodo::class,
        Persona::class,
        Comunidad::class,
        Hogar::class,
        VinculoFamiliar::class,
        Programa::class,
        MallaCurricular::class,
        Grupo::class,
        Seccion::class,
        SeccionMalla::class,
        HorarioSeccion::class,
        ContenidoCurricular::class,
        RecursoContenido::class,
        Ruta::class,
        ParadaRuta::class,
        Patrocinador::class,
        Indicador::class,
        TipoReporte::class,
        Colaborador::class,
        Convocatoria::class,
        Solicitud::class,
        EnvioPpi::class,
        RespuestaCompassion::class,
        Participante::class,
        TutorSeccion::class,
        Asignacion::class,
        Sesion::class,
        SesionSeccion::class,
        Asistencia::class,
        Carta::class,
        User::class,
        Anexo::class,
        Entrevista::class,
        RutasArchivo::class,
        BitacoraConvocatoria::class,
        BitacoraSolicitud::class,
        BitacoraEnvioPpi::class,
        BitacoraRespuestaCompassion::class,
        Recorrido::class,
        EventoRecorrido::class,
        FichaFamiliar::class,
        MiembroHogar::class,
        SituacionPadres::class,
        InteresTarea::class,
        RevisionFamiliar::class,
        Aviso::class,
        EvidenciaActividad::class,
        ActividadComunitaria::class,
        ResponsableActividad::class,
        ParticipacionActividad::class,
        CasoSeguimiento::class,
        EvidenciaSeguimiento::class,
        RevisionSeguimiento::class,
        SituacionParticipante::class,
        BitacoraAsignacion::class,
        BitacoraSesion::class,
        BitacoraAsistencia::class,
        BitacoraRecorrido::class,
        BitacoraFichaFamiliar::class,
        BitacoraAviso::class,
        BitacoraCasoSeguimiento::class,
        BitacoraSituacionParticipante::class,
        BitacoraParticipante::class,
        ChequeoMedico::class,
        ExamenFisico::class,
        ChequeoSistema::class,
        PruebaLaboratorio::class,
        AplicacionVacuna::class,
        Atencion::class,
        CasoProteccion::class,
        SeguimientoSalud::class,
        EvolucionSeguimiento::class,
        AdjuntoSalud::class,
        BitacoraCasoProteccion::class,
        BitacoraSeguimientoSalud::class,
        RegistroRacion::class,
        SolicitudReembolso::class,
        EventoTramite::class,
        DocumentoSolicitud::class,
        EntregaCheque::class,
        DistribucionAyuda::class,
        EntregaAyuda::class,
        Patrocinio::class,
        MovimientoCarta::class,
        Regalo::class,
        EvidenciaEntrega::class,
        BitacoraSolicitudReembolso::class,
        BitacoraEventoTramite::class,
        BitacoraEntregaAyuda::class,
        BitacoraPatrocinio::class,
        MetaIndicador::class,
        EvaluacionIndividual::class,
        Reconocimiento::class,
        CierrePeriodo::class,
        ReporteCierre::class,
        BitacoraCierre::class,
        EntregaReporte::class,
        Permiso::class,
        Rol::class,
        RolPermiso::class,
        UsuarioRol::class,
        Bitacora::class,
        BitacoraEstadoBooleano::class,
    ];

    /** Se dejan en NULL porque el DDL los hace excluyentes o dependientes de otro dato. */
    private const SIN_ASIGNAR = [
        AdjuntoSalud::class => ['id_prueba', 'id_atencion', 'id_caso'],
        SeguimientoSalud::class => ['id_atencion', 'id_caso'],
        Aviso::class => ['id_asignacion'],
        EventoTramite::class => ['id_estado_decision_reembolso'],
        ChequeoMedico::class => ['id_usuario_firma'],
        EntregaAyuda::class => ['id_usuario_verificacion'],
        Regalo::class => ['id_usuario_entrega'],
        Asistencia::class => ['id_colaborador_corrige'],
        UsuarioRol::class => ['id_usuario_revoca'],
    ];

    private const FIJOS = [
        Aviso::class => ['motivo' => 'REVISION_FAMILIAR'],
        EventoRecorrido::class => ['tipo' => 'PARADA'],
    ];

    public function run(): void
    {
        foreach (self::MODELOS as $modelo) {
            $this->sembrar($modelo);
        }
    }

    /** @param  class-string<Model>  $modelo */
    private function sembrar(string $modelo): void
    {
        $tabla = (new $modelo)->getTable();
        $llaves = Schema::getForeignKeys($tabla);
        $padres = [];

        foreach ($llaves as $indice => $llave) {
            $padres[$indice] = DB::table($llave['foreign_table'])->orderBy($llave['foreign_columns'][0])->get();
        }

        // Candidatos, cuidadores y colaboradores son tres grupos distintos de personas.
        $total = $modelo === Persona::class ? self::REGISTROS * 3 : self::REGISTROS;
        $omitir = self::SIN_ASIGNAR[$modelo] ?? [];

        if (str_starts_with($tabla, 'bitacora')) {
            $omitir[] = 'id_estado_anterior';
        }

        for ($i = 0; $i < $total; $i++) {
            $atributos = self::FIJOS[$modelo] ?? [];

            foreach ($llaves as $indice => $llave) {
                foreach ($llave['columns'] as $posicion => $columna) {
                    if (in_array($columna, $omitir, true)) {
                        continue;
                    }

                    $desplazamiento = 0;

                    if ($llave['foreign_table'] === 'persona') {
                        $desplazamiento = match (true) {
                            str_contains($columna, 'cuidador') => self::REGISTROS,
                            $columna === 'id_colaborador' => self::REGISTROS * 2,
                            default => 0,
                        };
                    }

                    $fila = $padres[$indice][($desplazamiento + $i) % $padres[$indice]->count()];
                    $atributos[$columna] = $fila->{$llave['foreign_columns'][$posicion]};
                }
            }

            if ($modelo === User::class) {
                $atributos['password'] = Str::password(16);
            }

            $modelo::factory()->create($atributos);
        }
    }
}
