@extends('layouts.app')

@section('content')
<h1>Lista de Entrenadores</h1>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Especialidad</th>
            <th>Teléfono</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($entrenadores as $entrenador)
            <tr>
                <td>{{ $entrenador->id }}</td>
                <td>{{ $entrenador->nombre }}</td>
                <td>{{ $entrenador->especialidad }}</td>
                <td>{{ $entrenador->telefono ?? '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
