<?php

namespace App\Http\Controllers;

use App\Models\Ingreso;
use Illuminate\View\View;

/** Dashboard de inicio: cifras de los datos de ejemplo del grupo «Ingreso». */
class InicioController extends Controller
{
    public function __invoke(): View
    {
        return view('inicio', ['resumen' => Ingreso::resumen(), 'cupo' => Ingreso::CUPO]);
    }
}
