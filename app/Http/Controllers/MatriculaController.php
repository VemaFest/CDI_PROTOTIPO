<?php

namespace App\Http\Controllers;

use App\Http\Requests\MatriculaRequest;
use App\Models\Ingreso;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Proceso 04 · Matrícula (CU-04.1). */
class MatriculaController extends Controller
{
    public function index(): View
    {
        $expedientes = collect(Ingreso::cargar()['expedientes']);

        return view('ingreso.matricula.index', [
            'candidatos' => $expedientes->where('seleccionado', true)
                ->map(fn (array $expediente): array => [...$expediente, 'impedimento' => Ingreso::impedimentoDeMatricula($expediente)]),
            'matriculas' => $expedientes->whereNotNull('matricula')->sortBy('matricula.correlativo'),
        ]);
    }

    /** Pasos 1 a 5: consulta la resolución y el expediente, verifica la matrícula activa y pide código y correlativo. */
    public function create(int $expediente): View
    {
        $candidato = Ingreso::expediente($expediente);

        return view('ingreso.matricula.create', [
            'candidato' => $candidato,
            'impedimento' => Ingreso::impedimentoDeMatricula($candidato),
            'correlativoSugerido' => Ingreso::siguienteCorrelativo(),
        ]);
    }

    /** Paso 6: muestra el resumen para confirmar. No guarda nada (RN-03). */
    public function revisar(MatriculaRequest $request, int $expediente): View|RedirectResponse
    {
        $candidato = Ingreso::expediente($expediente);

        if ($impedimento = Ingreso::impedimentoDeMatricula($candidato)) {
            return to_route('matricula.index')->with('error', "No se puede matricular a {$candidato['solicitante']}. {$impedimento}");
        }

        return view('ingreso.matricula.revisar', [
            'candidato' => $candidato,
            'matricula' => $request->safe()->only(['codigo', 'correlativo']),
        ]);
    }

    /** A3: el actor cancela antes de guardar; no se crea matrícula ni se altera el candidato. */
    public function cancelar(int $expediente): RedirectResponse
    {
        $candidato = Ingreso::expediente($expediente);

        return to_route('matricula.index')->with('aviso', "Se canceló la matrícula de {$candidato['solicitante']}. No se guardó nada.");
    }

    /** Pasos 7 y 8: vuelve a validar las condiciones y registra la matrícula completa o no la registra (A4). */
    public function store(MatriculaRequest $request, int $expediente): RedirectResponse
    {
        $candidato = Ingreso::expediente($expediente);

        if ($impedimento = Ingreso::impedimentoDeMatricula($candidato)) {
            return to_route('matricula.index')->with('error', "No se registró la matrícula de {$candidato['solicitante']}. {$impedimento}");
        }

        $matricula = [
            'codigo' => $request->string('codigo')->toString(),
            'correlativo' => $request->integer('correlativo'),
            'fecha' => now()->format('d/m/Y'),
        ];

        Ingreso::actualizar($expediente, ['matricula' => $matricula]);

        return to_route('matricula.index')->with(
            'exito',
            "Matrícula registrada: {$candidato['solicitante']}, código {$matricula['codigo']}, correlativo {$matricula['correlativo']}.",
        );
    }
}
