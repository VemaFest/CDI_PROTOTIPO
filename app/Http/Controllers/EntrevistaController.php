<?php

namespace App\Http\Controllers;

use App\Models\Ingreso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/** Proceso 02 · Entrevista y ficha PPI. */
class EntrevistaController extends Controller
{
    public function index(): View
    {
        return view('ingreso.entrevistas.index', [
            'expedientes' => collect(Ingreso::cargar()['expedientes'])->where('seleccionado', true),
        ]);
    }

    public function show(int $expediente): View
    {
        return view('ingreso.entrevistas.show', ['expediente' => $this->seleccionado($expediente)]);
    }

    public function store(Request $request, int $expediente): RedirectResponse
    {
        $solicitud = $this->seleccionado($expediente);

        if ($solicitud['entrevista'] !== null) {
            return to_route('entrevistas.show', $expediente)->with('error', 'La entrevista ya estaba registrada; no se modificó.');
        }

        $validados = $request->validate([
            'fecha' => ['required', 'date', 'before_or_equal:today'],
            'entrevistador' => ['required', 'string', 'max:100'],
            'observaciones' => ['nullable', 'string', 'max:500'],
        ], Ingreso::MENSAJES_DE_VALIDACION);

        Ingreso::actualizar($expediente, ['entrevista' => [
            'fecha' => Carbon::parse($validados['fecha'])->format('d/m/Y'),
            'entrevistador' => $validados['entrevistador'],
            'observaciones' => $validados['observaciones'] ?? '',
        ]]);

        return to_route('entrevistas.show', $expediente)->with('exito', 'Entrevista y ficha PPI registradas.');
    }

    /**
     * Solo los candidatos seleccionados en el proceso 01 pasan a entrevista.
     *
     * @return array<string, mixed>
     */
    private function seleccionado(int $expediente): array
    {
        $solicitud = Ingreso::expediente($expediente);
        abort_unless($solicitud['seleccionado'], 404);

        return $solicitud;
    }
}
