<?php

namespace App\Http\Controllers;

use App\Models\Ubicacion;

class UbicacionController extends Controller
{
    public function index()
    {
        $ubicaciones = Ubicacion::all();

        return view('ubicaciones', compact('ubicaciones'));
    }
}