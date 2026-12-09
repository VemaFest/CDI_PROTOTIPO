<?php

namespace Database\Seeders;

use App\Models\Colaborador;
use App\Models\Comunidad;
use App\Models\Convocatoria;
use App\Models\Entrevista;
use App\Models\EnvioPpi;
use App\Models\EstadoConvocatoria;
use App\Models\EstadoCupoSolicitud;
use App\Models\EstadoEnvioPpi;
use App\Models\EstadoParticipante;
use App\Models\EstadoRespuestaCompassion;
use App\Models\Hogar;
use App\Models\Ingreso;
use App\Models\Parentesco;
use App\Models\Participante;
use App\Models\Periodo;
use App\Models\Persona;
use App\Models\RespuestaCompassion;
use App\Models\RutasArchivo;
use App\Models\Sexo;
use App\Models\Solicitud;
use App\Models\VinculoFamiliar;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;

/**
 * Convocatoria vigente con 8 casos de ejemplo de los procesos 01 a 04 (nombres evidentemente ficticios).
 * Requiere CatalogoSeeder y un usuario autenticado, que queda ligado a un colaborador.
 */
class IngresoSeeder extends Seeder
{
    /** [seleccionado, expediente completo, entrevista, estado PPI, matrícula] */
    private const CASOS = [
        1 => [true, true, true, 'aprobado', false],
        2 => [true, true, true, 'aprobado', false],
        3 => [true, true, true, 'rechazado', false],
        4 => [true, true, true, 'enviado', false],
        5 => [true, true, true, 'aprobado', true],
        6 => [true, true, false, 'sin_enviar', false],
        7 => [false, true, false, 'sin_enviar', false],
        8 => [false, false, false, 'sin_enviar', false],
    ];

    public function run(): void
    {
        $colaborador = Colaborador::create([
            'id_colaborador' => Persona::create(['primer_nombre' => 'Colaborador', 'primer_apellido' => 'de ejemplo'])->id_persona,
            'correo' => 'colaborador@example.com',
            'activo' => true,
        ])->id_colaborador;
        Auth::user()->forceFill(['id_colaborador' => $colaborador])->save();

        // Año fiscal de julio a junio que contiene la fecha de hoy.
        $inicio = Date::create(today()->subMonths(6)->year, 7, 1);
        $convocatoria = Convocatoria::create([
            'id_periodo' => Periodo::create(['fecha_inicio' => $inicio, 'fecha_fin' => $inicio->copy()->addYear()->subDay()])->id_periodo,
            'fecha_apertura' => $inicio,
            'fecha_cierre' => $inicio->copy()->addYear()->subDay(),
            'cupo_ingreso' => 25,
            'id_estado_convocatoria' => Ingreso::estado(EstadoConvocatoria::class, 'ABIERTA'),
            'id_colaborador_apertura' => $colaborador,
        ]);

        $comunidades = collect(['A', 'B', 'C'])->map(fn (string $letra) => Comunidad::create(['nombre_comunidad' => "Comunidad de ejemplo {$letra}"])->id_comunidad);
        $sexo = Sexo::firstOrFail()->id_sexo;
        $parentesco = Parentesco::firstOrFail()->id_parentesco;

        foreach (self::CASOS as $n => [$seleccionado, $completo, $entrevistado, $ppi, $matriculado]) {
            $candidato = Persona::create([
                'primer_nombre' => 'Solicitante',
                'primer_apellido' => "de ejemplo {$n}",
                'fecha_nacimiento' => $completo ? today()->subYears(6) : null,
                'id_sexo' => $completo ? $sexo : null,
            ]);
            $cuidador = Persona::create(['primer_nombre' => 'Cuidador', 'primer_apellido' => "de ejemplo {$n}"]);
            $recepcion = today()->subDays(40 - $n);
            $comunidad = $comunidades[$n % 3];
            $direccion = "Dirección de ejemplo {$n}";

            VinculoFamiliar::create([
                'id_candidato' => $candidato->id_persona,
                'vigente_desde' => $recepcion,
                'id_hogar' => Hogar::create(['id_comunidad' => $comunidad, 'direccion' => $direccion, 'fecha_registro' => $recepcion])->id_hogar,
                'id_cuidador' => $cuidador->id_persona,
                'id_parentesco' => $parentesco,
            ]);

            $solicitud = Solicitud::create([
                'id_convocatoria' => $convocatoria->id_convocatoria,
                'correlativo' => "S-0{$n}",
                'id_candidato' => $candidato->id_persona,
                'vinculo_desde' => $recepcion,
                'fecha_recepcion' => $recepcion,
                'id_comunidad_recepcion' => $comunidad,
                'domicilio_recepcion' => $direccion,
                'minutos_traslado' => 5 * $n,
                'valoracion_espiritual' => $completo ? $n : null,
                'id_colaborador_receptor' => $colaborador,
                'id_estado_cupo_solicitud' => Ingreso::estado(EstadoCupoSolicitud::class, $seleccionado ? 'SELECCIONADA' : 'PENDIENTE'),
                'fecha_decision_cupo' => $seleccionado ? today()->subDays(30) : null,
                'id_colaborador_registra_cupo' => $seleccionado ? $colaborador : null,
            ]);

            if (! $entrevistado) {
                continue;
            }

            Entrevista::create([
                'id_solicitud' => $solicitud->id_solicitud,
                'fecha_entrevista' => today()->subDays(25),
                'id_cuidador_informante' => $cuidador->id_persona,
                'id_colaborador_entrevistador' => $colaborador,
                'version_formulario' => 'Honduras 2019',
                'observaciones' => 'Observaciones de ejemplo.',
            ]);
            RutasArchivo::create(['id_solicitud' => $solicitud->id_solicitud]);

            if ($ppi === 'sin_enviar') {
                continue;
            }

            $envio = EnvioPpi::create([
                'id_solicitud' => $solicitud->id_solicitud,
                'id_estado_envio_ppi' => Ingreso::estado(EstadoEnvioPpi::class, 'ENVIADO'),
                'fecha_envio' => today()->subDays(20),
                'destinatario' => 'facilitador@example.com',
                'id_colaborador_remitente' => $colaborador,
            ]);

            if ($ppi === 'enviado') {
                continue;
            }

            RespuestaCompassion::create([
                'id_envio' => $envio->id_envio,
                'id_estado_respuesta_compassion' => Ingreso::estado(EstadoRespuestaCompassion::class, mb_strtoupper($ppi)),
                'fecha_respuesta' => today()->subDays(10),
                'id_colaborador_registra_respuesta' => $colaborador,
            ]);

            if ($matriculado) {
                Participante::create([
                    'id_participante' => $candidato->id_persona,
                    'id_envio_ppi' => $envio->id_envio,
                    'codigo_participante' => "Ejemplo-{$n}",
                    'correlativo_matricula' => '1',
                    'fecha_matricula' => today()->subDays(5),
                    'id_estado_participante' => Ingreso::estado(EstadoParticipante::class, 'ACTIVO'),
                    'id_colaborador_matricula' => $colaborador,
                ]);
            }
        }
    }
}
