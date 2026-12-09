<?php

namespace App\Http\Controllers;

use App\Http\Requests\MatriculaRequest;
use App\Models\BitacoraParticipante;
use App\Models\EstadoParticipante;
use App\Models\Ingreso;
use App\Models\Participante;
use App\Models\Solicitud;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Proceso 04 · Matrícula (CU-04.1): tabla participante. */
class MatriculaController extends Controller
{
    public function index(): View
    {
        return view('ingreso.matricula.index', [
            'solicitudes' => Ingreso::solicitudes()->filter->estaSeleccionada(),
            // shortcut: sin paginación; paginar cuando haya más de un centenar de participantes.
            'participantes' => Participante::with('persona', 'estadoParticipante')->orderByDesc('fecha_matricula')->get(),
        ]);
    }

    /** Pasos 1 a 5: consulta la resolución y el expediente, verifica la matrícula activa y pide código y correlativo. */
    public function create(Solicitud $solicitud): View
    {
        return view('ingreso.matricula.create', [
            'solicitud' => $solicitud,
            'impedimento' => $solicitud->impedimentoDeMatricula(),
            'correlativoSugerido' => Ingreso::siguienteCorrelativo(),
        ]);
    }

    /** Paso 6: muestra el resumen para confirmar. No guarda nada (RN-03). */
    public function revisar(MatriculaRequest $request, Solicitud $solicitud): View|RedirectResponse
    {
        if ($impedimento = $solicitud->impedimentoDeMatricula()) {
            return to_route('matricula.index')->with('error', "No se puede matricular a {$solicitud->candidato->nombre_completo}. {$impedimento}");
        }

        return view('ingreso.matricula.revisar', ['solicitud' => $solicitud, 'matricula' => $request->validated()]);
    }

    /** A3: el actor cancela antes de guardar; no se crea matrícula ni se altera el candidato. */
    public function cancelar(Solicitud $solicitud): RedirectResponse
    {
        return to_route('matricula.index')->with('aviso', "Se canceló la matrícula de {$solicitud->candidato->nombre_completo}. No se guardó nada.");
    }

    /**
     * Pasos 7 y 8: vuelve a validar las condiciones y registra la matrícula completa o no la registra (A4).
     * Sin MatriculaRequest en la firma: el impedimento (A1, A2) se informa antes que los errores de campo.
     */
    public function store(Solicitud $solicitud): RedirectResponse
    {
        $nombre = $solicitud->candidato->nombre_completo;
        $rechazo = fn (string $impedimento): RedirectResponse => to_route('matricula.index')->with('error', "No se registró la matrícula de {$nombre}. {$impedimento}");

        if ($impedimento = $solicitud->impedimentoDeMatricula()) {
            return $rechazo($impedimento);
        }

        $datos = app(MatriculaRequest::class)->validated();
        $colaborador = Ingreso::colaboradorActual();

        $impedimento = DB::transaction(function () use ($datos, $solicitud, $colaborador): ?string {
            Solicitud::lockForUpdate()->findOrFail($solicitud->id_solicitud);

            if ($impedimento = $solicitud->impedimentoDeMatricula()) {
                return $impedimento;
            }

            $participante = Participante::create([
                'id_participante' => $solicitud->id_candidato,
                'id_envio_ppi' => $solicitud->ultimoEnvio()->id_envio,
                'id_estado_participante' => Ingreso::estado(EstadoParticipante::class, 'ACTIVO'),
                'id_colaborador_matricula' => $colaborador,
                ...$datos,
            ]);

            BitacoraParticipante::create(['id_participante' => $participante->id_participante, 'id_estado_nuevo' => $participante->id_estado_participante, 'id_usuario' => Auth::id(), 'fecha_cambio' => now()]);

            return null;
        });

        if ($impedimento) {
            return $rechazo($impedimento);
        }

        return to_route('matricula.index')->with('exito', "Matrícula registrada: {$nombre}, código {$datos['codigo_participante']}, correlativo {$datos['correlativo_matricula']}.");
    }
}
