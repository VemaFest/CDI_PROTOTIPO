<?php

namespace App\Http\Controllers;

use App\Models\Anexo;
use App\Models\Entrevista;
use App\Models\Ingreso;
use App\Models\RutasArchivo;
use App\Models\Solicitud;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Proceso 02 · Entrevista y ficha PPI: tablas entrevista, anexo y rutas_archivo. */
class EntrevistaController extends Controller
{
    /** Columna de rutas_archivo => columna con su fecha de carga. */
    private const ARCHIVOS = [
        'foto_participante' => 'carga_foto_participante_en',
        'archivo_ppi' => 'carga_archivo_ppi_en',
        'foto_vivienda' => 'carga_foto_vivienda_en',
    ];

    public function index(): View
    {
        return view('ingreso.entrevistas.index', [
            'solicitudes' => Ingreso::solicitudes()->filter->estaSeleccionada(),
        ]);
    }

    public function show(Solicitud $solicitud): View
    {
        $this->exigirSeleccionada($solicitud);

        return view('ingreso.entrevistas.show', [
            'solicitud' => $solicitud,
            'vinculo' => $solicitud->vinculo(),
            'colaboradores' => Ingreso::colaboradores(),
            'colaboradorActual' => Auth::user()->id_colaborador,
        ]);
    }

    public function store(Request $request, Solicitud $solicitud): RedirectResponse
    {
        $this->exigirSeleccionada($solicitud);

        if ($solicitud->entrevista) {
            return to_route('entrevistas.show', $solicitud)->with('error', 'La entrevista ya estaba registrada; no se modificó.');
        }

        $datos = $request->validate([
            'fecha_entrevista' => ['required', 'date', 'before_or_equal:today'],
            'id_colaborador_entrevistador' => ['required', 'exists:colaborador,id_colaborador'],
            'id_cuidador_informante' => ['required', 'in:'.$solicitud->vinculo()?->id_cuidador],
            'version_formulario' => ['required', 'string', 'max:60'],
            'observaciones' => ['nullable', 'string', 'max:500'],
            'anexo' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'foto_participante' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
            'archivo_ppi' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'foto_vivienda' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ], Ingreso::MENSAJES_DE_VALIDACION);

        // Disco privado: son documentos y fotos de menores.
        // shortcut: si la transacción falla quedan archivos sin registro; limpiarlos antes de producción.
        DB::transaction(function () use ($request, $solicitud, $datos): void {
            $carpeta = "ingreso/{$solicitud->id_solicitud}";
            $anexo = $request->file('anexo');

            Entrevista::create([
                'id_solicitud' => $solicitud->id_solicitud,
                'id_anexo' => $anexo ? Anexo::create([
                    'nombre' => str($anexo->getClientOriginalName())->limit(147)->value(),
                    'ruta_archivo' => $anexo->store($carpeta, 'local'),
                    'fecha_carga' => now(),
                    'id_usuario_carga' => Auth::id(),
                ])->id_anexo : null,
                'fecha_entrevista' => $datos['fecha_entrevista'],
                'id_cuidador_informante' => $datos['id_cuidador_informante'],
                'id_colaborador_entrevistador' => $datos['id_colaborador_entrevistador'],
                'version_formulario' => $datos['version_formulario'],
                'observaciones' => $datos['observaciones'] ?? null,
            ]);

            $rutas = [];

            foreach (self::ARCHIVOS as $campo => $cargadoEn) {
                if ($archivo = $request->file($campo)) {
                    $rutas[$campo] = $archivo->store($carpeta, 'local');
                    $rutas[$cargadoEn] = now();
                }
            }

            RutasArchivo::create(['id_solicitud' => $solicitud->id_solicitud, ...$rutas]);
        });

        return to_route('entrevistas.show', $solicitud)->with('exito', 'Entrevista y ficha PPI registradas.');
    }

    /** Solo los candidatos seleccionados en el proceso 01 pasan a entrevista. */
    private function exigirSeleccionada(Solicitud $solicitud): void
    {
        abort_unless($solicitud->estaSeleccionada(), 404);
    }
}
