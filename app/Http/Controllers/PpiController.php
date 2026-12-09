<?php

namespace App\Http\Controllers;

use App\Models\BitacoraEnvioPpi;
use App\Models\BitacoraRespuestaCompassion;
use App\Models\EnvioPpi;
use App\Models\EstadoEnvioPpi;
use App\Models\EstadoRespuestaCompassion;
use App\Models\Ingreso;
use App\Models\RespuestaCompassion;
use App\Models\Solicitud;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Proceso 03 · Envío del PPI y respuesta de Compassion: tablas envio_ppi y respuesta_compassion. */
class PpiController extends Controller
{
    public function index(): View
    {
        return view('ingreso.ppi.index', [
            'solicitudes' => Ingreso::solicitudes()->whereNotNull('entrevista'),
        ]);
    }

    public function show(Solicitud $solicitud): View
    {
        $this->exigirEntrevista($solicitud);

        return view('ingreso.ppi.show', [
            'solicitud' => $solicitud,
            'resultados' => EstadoRespuestaCompassion::whereIn('codigo', ['APROBADO', 'RECHAZADO'])->pluck('nombre', 'id_estado_respuesta_compassion')->all(),
        ]);
    }

    public function envio(Request $request, Solicitud $solicitud): RedirectResponse
    {
        $this->exigirEntrevista($solicitud);
        $colaborador = Ingreso::colaboradorActual();

        if ($solicitud->estadoPpi() !== 'sin_enviar') {
            return to_route('ppi.show', $solicitud)->with('error', 'El PPI ya fue enviado; no se registró otro envío.');
        }

        $datos = $request->validate([
            'destinatario' => ['required', 'email', 'max:200'],
            'fecha_envio' => ['required', 'date', 'before_or_equal:today'],
            'observaciones' => ['nullable', 'string', 'max:500'],
        ], Ingreso::MENSAJES_DE_VALIDACION);

        DB::transaction(function () use ($solicitud, $datos, $colaborador): void {
            $archivos = $solicitud->entrevista->rutasArchivo;

            $envio = EnvioPpi::create([
                'id_solicitud' => $solicitud->id_solicitud,
                'id_estado_envio_ppi' => Ingreso::estado(EstadoEnvioPpi::class, 'ENVIADO'),
                'fecha_envio' => $datos['fecha_envio'],
                'destinatario' => $datos['destinatario'],
                'ruta_ppi_enviado' => $archivos?->archivo_ppi,
                'ruta_foto_participante_enviada' => $archivos?->foto_participante,
                'ruta_foto_vivienda_enviada' => $archivos?->foto_vivienda,
                'observaciones' => $datos['observaciones'] ?? null,
                'id_colaborador_remitente' => $colaborador,
            ]);

            BitacoraEnvioPpi::create(['id_envio' => $envio->id_envio, 'id_estado_nuevo' => $envio->id_estado_envio_ppi, 'id_usuario' => Auth::id(), 'fecha_cambio' => now()]);
        });

        return to_route('ppi.show', $solicitud)->with('exito', 'Envío del PPI registrado.');
    }

    public function respuesta(Request $request, Solicitud $solicitud): RedirectResponse
    {
        $this->exigirEntrevista($solicitud);
        $colaborador = Ingreso::colaboradorActual();

        if ($solicitud->estadoPpi() !== 'enviado') {
            return to_route('ppi.show', $solicitud)->with('error', 'Solo se registra la respuesta de un PPI enviado y sin respuesta.');
        }

        $datos = $request->validate([
            'id_estado_respuesta_compassion' => ['required', 'exists:estado_respuesta_compassion,id_estado_respuesta_compassion'],
            'fecha_respuesta' => ['required', 'date', 'before_or_equal:today'],
            'porcentaje_ppi' => ['nullable', 'numeric', 'between:0,100'],
            'observaciones' => ['nullable', 'string', 'max:500'],
        ], Ingreso::MENSAJES_DE_VALIDACION);

        DB::transaction(function () use ($solicitud, $datos, $colaborador): void {
            $respuesta = RespuestaCompassion::updateOrCreate(
                ['id_envio' => $solicitud->ultimoEnvio()->id_envio],
                [...$datos, 'id_colaborador_registra_respuesta' => $colaborador],
            );

            BitacoraRespuestaCompassion::create(['id_respuesta_compassion' => $respuesta->id_respuesta_compassion, 'id_estado_nuevo' => $respuesta->id_estado_respuesta_compassion, 'id_usuario' => Auth::id(), 'fecha_cambio' => now()]);
        });

        return to_route('ppi.show', $solicitud)->with('exito', 'Respuesta de Compassion registrada.');
    }

    /** El PPI se envía solo después de registrar la entrevista (proceso 02). */
    private function exigirEntrevista(Solicitud $solicitud): void
    {
        abort_if($solicitud->entrevista === null, 404);
    }
}
