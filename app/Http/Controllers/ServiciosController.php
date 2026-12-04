<?php

namespace App\Http\Controllers;

use App\Models\Servicios;
use Illuminate\View\View;

/** Procesos 09 a 17 · Servicios y seguimiento (pantallas de solo lectura con datos de ejemplo). */
class ServiciosController extends Controller
{
    public function mostrar(string $clave): View
    {
        return view('servicios.pantalla', Servicios::pantalla($clave) ?? abort(404));
    }
}
