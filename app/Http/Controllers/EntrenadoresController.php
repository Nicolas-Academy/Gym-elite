<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EntrenadoresController extends Controller
{
    public function index()
    {
        $entrenadores = DB::table('entrenadores')->get();
        return view('entrenadores.index', ['entrenadores' => $entrenadores]);
    }
}

