<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PasswordController extends Controller
{
    public function index()
    {
        return view('password.index');
    }

    public function store(Request $request)
    {
        $longitud = $request->longitud;

        $caracteres = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $password = substr(str_shuffle($caracteres), 0, $longitud);

        return view('password.index', compact('password'));
    }
}