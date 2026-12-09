<?php

namespace App\Http\Controllers;

use App\Models\Ingreso;
use Illuminate\View\View;

/** Dashboard de inicio: cifras de la convocatoria actual (grupo «Ingreso»). */
class InicioController extends Controller
{
    public function __invoke(): View
    {
        $resumen = Ingreso::resumen();

        return view('inicio', ['resumen' => $resumen, 'cupo' => $resumen['cupo']]);
    }
}
