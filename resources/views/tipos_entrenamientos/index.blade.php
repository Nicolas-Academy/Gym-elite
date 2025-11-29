@extends('layouts.app')

@section('content')
<h1>Lista de Tipos de Entrenamiento</h1>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Tokens requeridos</th>
            <th>Duración (min)</th>
            <th>Multiplicador</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($tipos as $tipo)
            <tr>
                <td>{{ $tipo->id }}</td>
                <td>{{ $tipo->nombre }}</td>
                <td>{{ $tipo->tokens_requeridos }}</td>
                <td>{{ $tipo->duracion_minutos }}</td>
                <td>{{ $tipo->multiplicador }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
