<?php

namespace App\Http\Controllers;

use App\Models\Venta;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with('producto')->get();

        return view('ventas', compact('ventas'));
    }
}