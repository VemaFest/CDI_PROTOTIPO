<?php

namespace App\Http\Controllers;

use App\Models\Ingreso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Proceso 03 · Envío del PPI y respuesta de Compassion. */
class PpiController extends Controller
{
    public function index(): View
    {
        return view('ingreso.ppi.index', [
            'expedientes' => collect(Ingreso::cargar()['expedientes'])->whereNotNull('entrevista'),
        ]);
    }

    public function show(int $expediente): View
    {
        return view('ingreso.ppi.show', ['expediente' => $this->entrevistado($expediente)]);
    }

    public function envio(int $expediente): RedirectResponse
    {
        $solicitud = $this->entrevistado($expediente);

        if ($solicitud['ppi'] !== 'sin_enviar') {
            return to_route('ppi.show', $expediente)->with('error', 'El PPI ya fue enviado; no se registró otro envío.');
        }

        Ingreso::actualizar($expediente, [
            'ppi' => 'enviado',
            'historial_ppi' => [...$solicitud['historial_ppi'], ['fecha' => now()->format('d/m/Y'), 'evento' => 'PPI enviado al facilitador.']],
        ]);

        return to_route('ppi.show', $expediente)->with('exito', 'Envío del PPI registrado.');
    }

    public function respuesta(Request $request, int $expediente): RedirectResponse
    {
        $solicitud = $this->entrevistado($expediente);

        if ($solicitud['ppi'] !== 'enviado') {
            return to_route('ppi.show', $expediente)->with('error', 'Solo se registra la respuesta de un PPI enviado y sin respuesta.');
        }

        $validados = $request->validate([
            'resultado' => ['required', Rule::in(['aprobado', 'rechazado'])],
        ], Ingreso::MENSAJES_DE_VALIDACION);

        Ingreso::actualizar($expediente, [
            'ppi' => $validados['resultado'],
            'historial_ppi' => [...$solicitud['historial_ppi'], ['fecha' => now()->format('d/m/Y'), 'evento' => "Respuesta de Compassion: {$validados['resultado']}."]],
        ]);

        return to_route('ppi.show', $expediente)->with('exito', 'Respuesta de Compassion registrada.');
    }

    /**
     * El PPI se envía solo después de registrar la entrevista (proceso 02).
     *
     * @return array<string, mixed>
     */
    private function entrevistado(int $expediente): array
    {
        $solicitud = Ingreso::expediente($expediente);
        abort_if($solicitud['entrevista'] === null, 404);

        return $solicitud;
    }
}
