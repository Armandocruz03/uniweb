<?php

use Illuminate\Support\Facades\Route;
use App\Models\Universidad;



Route::get('/', function () {

    $universidades = Universidad::all();

    return view('universidad', compact('universidades'));

});

