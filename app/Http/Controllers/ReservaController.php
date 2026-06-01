<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReservaController extends Controller
{
    public function index()
    {
        return view('reservas.index');
    }

    public function store(Request $request)
    {
        $nombre = $request->nombre;
        $fecha = $request->fecha;
        $hora = $request->hora;

        return view('reservas.index', compact('nombre', 'fecha', 'hora'));
    }
}