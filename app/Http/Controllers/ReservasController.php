<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reserva;

class ReservasController extends Controller
{
    public function index()
    {
        $reservas = Reserva::with(['cliente','entrenador','tipoEntrenamiento'])->get();
        return view('reservas.index', compact('reservas'));
    }
}
