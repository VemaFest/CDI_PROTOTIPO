<?php

namespace App\Http\Controllers;

use App\Http\Requests\SolicitudRequest;
use App\Models\BitacoraConvocatoria;
use App\Models\BitacoraSolicitud;
use App\Models\Comunidad;
use App\Models\Convocatoria;
use App\Models\EstadoConvocatoria;
use App\Models\EstadoCupoSolicitud;
use App\Models\Hogar;
use App\Models\Ingreso;
use App\Models\Parentesco;
use App\Models\Persona;
use App\Models\Sexo;
use App\Models\Solicitud;
use App\Models\VinculoFamiliar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Fluent;
use Illuminate\View\View;

/** Proceso 01 · Recepción de solicitudes. */
class SolicitudController extends Controller
{
    public function index(): View
    {
        $solicitudes = Ingreso::solicitudes();

        return view('ingreso.solicitudes.index', [
            'convocatoria' => Ingreso::convocatoriaActual(),
            // Primero lo que requiere acción: expediente incompleto, luego por seleccionar, al final los seleccionados.
            'solicitudes' => $solicitudes->sortBy(fn (Solicitud $s): array => [! $s->expedienteCompleto() ? 0 : ($s->estaSeleccionada() ? 2 : 1), $s->id_solicitud]),
            'seleccionados' => $solicitudes->filter->estaSeleccionada()->count(),
        ]);
    }

    public function create(): View|RedirectResponse
    {
        if (! Ingreso::convocatoriaAbierta()) {
            return to_route('solicitudes.index')->with('error', 'La convocatoria está cerrada: no se reciben solicitudes.');
        }

        return view('ingreso.solicitudes.create', [
            'sexos' => Sexo::orderBy('nombre')->pluck('nombre', 'id_sexo')->all(),
            'parentescos' => Parentesco::orderBy('nombre_parentesco')->pluck('nombre_parentesco', 'id_parentesco')->all(),
            'comunidades' => Comunidad::orderBy('nombre_comunidad')->pluck('nombre_comunidad', 'id_comunidad')->all(),
            'colaboradores' => Ingreso::colaboradores(),
            'colaboradorActual' => Auth::user()->id_colaborador,
        ]);
    }

    public function store(SolicitudRequest $request): RedirectResponse
    {
        $convocatoria = Ingreso::convocatoriaAbierta();

        if (! $convocatoria) {
            return to_route('solicitudes.index')->with('error', 'La convocatoria está cerrada: no se registró la solicitud.');
        }

        // Fluent devuelve null para los campos opcionales que no vengan.
        $datos = new Fluent($request->validated());

        $candidato = DB::transaction(function () use ($datos, $convocatoria): Persona {
            $candidato = $this->persona($datos, '');
            $cuidador = $this->persona($datos, 'cuidador_');
            $recepcion = Date::parse($datos->fecha_recepcion)->setTimeFrom(now());

            $vinculo = VinculoFamiliar::where('id_candidato', $candidato->id_persona)->whereNull('vigente_hasta')->first()
                ?? VinculoFamiliar::create([
                    'id_candidato' => $candidato->id_persona,
                    'vigente_desde' => $recepcion,
                    'id_hogar' => Hogar::create(['id_comunidad' => $datos->id_comunidad, 'direccion' => $datos->direccion, 'fecha_registro' => now()])->id_hogar,
                    'id_cuidador' => $cuidador->id_persona,
                    'id_parentesco' => $datos->id_parentesco,
                ]);

            $solicitud = Solicitud::create([
                'id_convocatoria' => $convocatoria->id_convocatoria,
                'correlativo' => $datos->correlativo,
                'id_candidato' => $candidato->id_persona,
                'vinculo_desde' => $vinculo->vigente_desde,
                'fecha_recepcion' => $recepcion,
                'id_comunidad_recepcion' => $datos->id_comunidad,
                'domicilio_recepcion' => $datos->direccion,
                'minutos_traslado' => $datos->minutos_traslado,
                'valoracion_espiritual' => $datos->valoracion_espiritual,
                'id_colaborador_receptor' => $datos->id_colaborador_receptor,
                'id_estado_cupo_solicitud' => Ingreso::estado(EstadoCupoSolicitud::class, 'PENDIENTE'),
            ]);

            $this->anotar($solicitud, null, $solicitud->id_estado_cupo_solicitud);

            return $candidato;
        });

        return to_route('solicitudes.index')->with('exito', "Solicitud de {$candidato->nombre_completo} registrada.");
    }

    public function convocatoria(): RedirectResponse
    {
        $convocatoria = Ingreso::convocatoriaActual() ?? abort(404);
        $abrir = $convocatoria->estadoConvocatoria->codigo !== 'ABIERTA';

        DB::transaction(function () use ($convocatoria, $abrir): void {
            $anterior = $convocatoria->id_estado_convocatoria;
            $convocatoria->update(['id_estado_convocatoria' => Ingreso::estado(EstadoConvocatoria::class, $abrir ? 'ABIERTA' : 'CERRADA')]);

            BitacoraConvocatoria::create([
                'id_convocatoria' => $convocatoria->id_convocatoria,
                'id_estado_anterior' => $anterior,
                'id_estado_nuevo' => $convocatoria->id_estado_convocatoria,
                'id_usuario' => Auth::id(),
                'fecha_cambio' => now(),
            ]);
        });

        return to_route('solicitudes.index')->with('exito', $abrir ? 'Convocatoria abierta.' : 'Convocatoria cerrada.');
    }

    /** Pide los datos que la recepción dejó en blanco. */
    public function expediente(Solicitud $solicitud): View
    {
        return view('ingreso.solicitudes.expediente', [
            'solicitud' => $solicitud,
            'sexos' => Sexo::orderBy('nombre')->pluck('nombre', 'id_sexo')->all(),
        ]);
    }

    public function completarExpediente(Request $request, Solicitud $solicitud): RedirectResponse
    {
        $datos = $request->validate([
            'fecha_nacimiento' => ['required', 'date', 'before:today'],
            'id_sexo' => ['required', 'exists:sexo,id_sexo'],
            'minutos_traslado' => ['required', 'integer', 'between:0,600'],
            'valoracion_espiritual' => ['required', 'integer', 'between:1,10'],
        ], Ingreso::MENSAJES_DE_VALIDACION);

        DB::transaction(function () use ($solicitud, $datos): void {
            $solicitud->candidato->update(['fecha_nacimiento' => $datos['fecha_nacimiento'], 'id_sexo' => $datos['id_sexo']]);
            $solicitud->update(['minutos_traslado' => $datos['minutos_traslado'], 'valoracion_espiritual' => $datos['valoracion_espiritual']]);
        });

        return to_route('solicitudes.index')->with('exito', "Expediente de {$solicitud->candidato->nombre_completo} completo.");
    }

    public function seleccionar(Solicitud $solicitud): RedirectResponse
    {
        $colaborador = Ingreso::colaboradorActual();
        $nombre = $solicitud->candidato->nombre_completo;

        $error = DB::transaction(function () use ($solicitud, $colaborador, $nombre): ?string {
            // El bloqueo de la convocatoria impide superar el cupo con selecciones simultáneas.
            $convocatoria = Convocatoria::lockForUpdate()->findOrFail($solicitud->id_convocatoria);
            $seleccionada = Ingreso::estado(EstadoCupoSolicitud::class, 'SELECCIONADA');
            $solicitud->refresh();

            $error = match (true) {
                $solicitud->estaSeleccionada() => "{$nombre} ya está seleccionado.",
                ! $solicitud->expedienteCompleto() => 'No se puede seleccionar: el expediente está incompleto.',
                Solicitud::where('id_convocatoria', $convocatoria->id_convocatoria)->where('id_estado_cupo_solicitud', $seleccionada)->count() >= $convocatoria->cupo_ingreso => 'No se puede seleccionar: el cupo del período está lleno.',
                default => null,
            };

            if (! $error) {
                $anterior = $solicitud->id_estado_cupo_solicitud;
                $solicitud->update(['id_estado_cupo_solicitud' => $seleccionada, 'fecha_decision_cupo' => now(), 'id_colaborador_registra_cupo' => $colaborador]);
                $this->anotar($solicitud, $anterior, $seleccionada);
            }

            return $error;
        });

        return to_route('solicitudes.index')->with($error ? 'error' : 'exito', $error ?? "{$nombre} seleccionado.");
    }

    /**
     * Reutiliza la persona con el mismo DNI (por ejemplo, el cuidador de varios hermanos) sin alterar sus datos.
     *
     * @param  Fluent<string, mixed>  $datos
     */
    private function persona(Fluent $datos, string $prefijo): Persona
    {
        $dni = $datos->get("{$prefijo}dni");
        $existente = $dni ? Persona::where('dni', $dni)->first() : null;

        return $existente ?? Persona::create(collect(['dni', 'primer_nombre', 'segundo_nombre', 'primer_apellido', 'segundo_apellido', 'fecha_nacimiento', 'id_sexo', 'telefono'])
            ->mapWithKeys(fn (string $campo): array => [$campo => $datos->get($prefijo.$campo)])
            ->all());
    }

    private function anotar(Solicitud $solicitud, ?int $anterior, int $nuevo): void
    {
        BitacoraSolicitud::create([
            'id_solicitud' => $solicitud->id_solicitud,
            'id_estado_anterior' => $anterior,
            'id_estado_nuevo' => $nuevo,
            'id_usuario' => Auth::id(),
            'fecha_cambio' => now(),
        ]);
    }
}
