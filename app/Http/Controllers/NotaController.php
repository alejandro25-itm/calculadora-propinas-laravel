<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotaController extends Controller
{
    private static $notas = [];

    public function index()
    {
        return view('notas.index', [
            'notas' => self::$notas
        ]);
    }

    public function store(Request $request)
    {
        self::$notas[] = [
            'titulo' => $request->titulo,
            'categoria' => $request->categoria,
            'contenido' => $request->nota
        ];

        return view('notas.index', [
            'notas' => self::$notas
        ]);
    }
}