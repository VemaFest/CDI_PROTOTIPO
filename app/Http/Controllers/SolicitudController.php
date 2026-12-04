<?php

namespace App\Http\Controllers;

use App\Models\Ingreso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Proceso 01 · Recepción de solicitudes. */
class SolicitudController extends Controller
{
    public function index(): View
    {
        return view('ingreso.solicitudes.index', [
            'datos' => Ingreso::cargar(),
            'seleccionados' => Ingreso::cantidadSeleccionados(),
        ]);
    }

    public function create(): View|RedirectResponse
    {
        if (! Ingreso::cargar()['convocatoria_abierta']) {
            return to_route('solicitudes.index')->with('error', 'La convocatoria está cerrada: no se reciben solicitudes.');
        }

        return view('ingreso.solicitudes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = Ingreso::cargar();

        if (! $datos['convocatoria_abierta']) {
            return to_route('solicitudes.index')->with('error', 'La convocatoria está cerrada: no se registró la solicitud.');
        }

        $validados = $request->validate([
            'solicitante' => ['required', 'string', 'max:100'],
            'cuidador' => ['required', 'string', 'max:100'],
            'traslado_minutos' => ['required', 'integer', 'min:0', 'max:600'],
            'necesidad_espiritual' => ['required', Rule::in(Ingreso::NECESIDADES_ESPIRITUALES)],
        ], Ingreso::MENSAJES_DE_VALIDACION);

        $id = max(array_keys($datos['expedientes'])) + 1;

        $datos['expedientes'][$id] = [
            'id' => $id,
            'solicitante' => $validados['solicitante'],
            'cuidador' => $validados['cuidador'],
            'fecha_solicitud' => now()->format('d/m/Y'),
            'traslado_minutos' => (int) $validados['traslado_minutos'],
            'necesidad_espiritual' => $validados['necesidad_espiritual'],
            'expediente_completo' => false,
            'seleccionado' => false,
            'entrevista' => null,
            'ppi' => 'sin_enviar',
            'historial_ppi' => [],
            'matricula' => null,
        ];

        Ingreso::guardar($datos);

        return to_route('solicitudes.index')->with('exito', "Solicitud de {$validados['solicitante']} registrada.");
    }

    public function convocatoria(): RedirectResponse
    {
        $datos = Ingreso::cargar();
        $datos['convocatoria_abierta'] = ! $datos['convocatoria_abierta'];
        Ingreso::guardar($datos);

        return to_route('solicitudes.index')->with('exito', $datos['convocatoria_abierta'] ? 'Convocatoria abierta.' : 'Convocatoria cerrada.');
    }

    public function completarExpediente(int $expediente): RedirectResponse
    {
        $solicitud = Ingreso::expediente($expediente);
        Ingreso::actualizar($expediente, ['expediente_completo' => true]);

        return to_route('solicitudes.index')->with('exito', "Expediente de {$solicitud['solicitante']} completo.");
    }

    public function seleccionar(int $expediente): RedirectResponse
    {
        $solicitud = Ingreso::expediente($expediente);

        $error = match (true) {
            $solicitud['seleccionado'] => "{$solicitud['solicitante']} ya está seleccionado.",
            ! $solicitud['expediente_completo'] => 'No se puede seleccionar: el expediente está incompleto.',
            Ingreso::cantidadSeleccionados() >= Ingreso::CUPO => 'No se puede seleccionar: el cupo del período está lleno.',
            default => null,
        };

        if ($error) {
            return to_route('solicitudes.index')->with('error', $error);
        }

        Ingreso::actualizar($expediente, ['seleccionado' => true]);

        return to_route('solicitudes.index')->with('exito', "{$solicitud['solicitante']} seleccionado.");
    }
}
