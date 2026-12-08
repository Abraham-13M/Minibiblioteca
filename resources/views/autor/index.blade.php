@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Listado de autores</h1>

    <a href="{{ route('autor.create') }}" class="btn btn-primary mb-3">
        Añadir autor
    </a>

    

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Apellidos</th>
                <th>Nacionalidad</th>
                <th>Fecha de nacimiento</th>
            </tr>
        </thead>

        <tbody>
            @forelse($autores as $autor)
                <tr>
                    <td>{{ $autor->nombre }}</td>
                    <td>{{ $autor->apellidos }}</td>
                    <td>{{ $autor->nacionalidad ?? '-' }}</td>
                    <td>{{ $autor->fecha_nacimiento ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No hay autores registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection