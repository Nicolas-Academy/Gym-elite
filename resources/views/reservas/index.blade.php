@extends('layouts.app')

@section('content')
<h1>Lista de Reservas</h1>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Cliente</th>
        <th>Entrenador</th>
        <th>Tipo Entrenamiento</th>
        <th>Fecha</th>
    </tr>
    @foreach ($reservas as $reserva)
    <tr>
        <td>{{ $reserva->id }}</td>
        <td>{{ $reserva->cliente->nombre }}</td>
        <td>{{ $reserva->entrenador->nombre }}</td>
        <td>{{ $reserva->tipoEntrenamiento->nombre }}</td>
        <td>{{ $reserva->fecha }}</td>
    </tr>
    @endforeach
</table>
@endsection
