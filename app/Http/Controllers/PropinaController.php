<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PropinaController extends Controller
{
    public function index(Request $request)
    {
        return view('propinas.index');
    }

    public function store(Request $request)
    {
        $total = $request->total;
        $porcentaje = $request->porcentaje;

        $propina = ($total * $porcentaje) / 100;

        return view('propinas.index', compact('propina'));
    }
}