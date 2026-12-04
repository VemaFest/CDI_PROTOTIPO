<?php

namespace App\Http\Controllers;

use App\Models\Organizacion;
use Illuminate\View\View;

/** Procesos 05 a 08 · Organización y actividades (pantallas de solo lectura con datos de ejemplo). */
class OrganizacionController extends Controller
{
    public function programas(): View
    {
        return view('organizacion.programas', ['secciones' => Organizacion::secciones()]);
    }

    public function actividades(): View
    {
        return view('organizacion.actividades', ['sesiones' => Organizacion::sesiones()]);
    }

    public function asistencia(): View
    {
        return view('organizacion.asistencia', ['registros' => Organizacion::asistencia()]);
    }

    public function transporte(): View
    {
        return view('organizacion.transporte', ['paradas' => Organizacion::paradas()]);
    }
}
