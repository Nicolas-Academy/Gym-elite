@extends('layouts.app')

@section('content')
<h1>Lista de Clientes</h1>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Edad</th>
            <th>Teléfono</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($clientes as $cliente)
            <tr>
                <td>{{ $cliente->id }}</td>
                <td>{{ $cliente->nombre }}</td>
                <td>{{ $cliente->correo }}</td>
                <td>{{ $cliente->edad }}</td>
                <td>{{ $cliente->telefono }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
