<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UniversidadController extends Controller
{
       public function index()
    {
        $universidades = Universidad::all();

        return view('universidad', compact('universidades'));
    }
}
