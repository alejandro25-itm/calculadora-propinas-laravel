<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GastoController extends Controller
{
    public function index()
    {
        return view('gastos.index');
    }

    public function store(Request $request)
    {
        $descripcion = $request->descripcion;
        $valor = $request->valor;

        return view('gastos.index', compact('descripcion', 'valor'));
    }
}