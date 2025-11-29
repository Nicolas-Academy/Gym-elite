<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TipoEntrenamientoController extends Controller
{
    public function index()
    {
        $tipos = DB::table('tipos_entrenamientos')->get();
        return view('tipos_entrenamientos.index', ['tipos' => $tipos]);
    }
}
