@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Listado de libros</h1>

    <a href="{{ route('libro.create') }}" class="btn btn-primary mb-3">
        Añadir libro
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Título</th>
                <th>Autor</th>
                <th>ISBN</th>
                <th>Año</th>
                <th>Páginas</th>
                <th>Sinopsis</th>
            </tr>
        </thead>
        <tbody>
            @forelse($libros as $libro)
                <tr>
                    <td>{{ $libro->titulo }}</td>
                    <td>
                        {{ $libro->autor->nombre }}
                        {{ $libro->autor->apellidos }}
                    </td>
                    <td>{{ $libro->isbn }}</td>
                    <td>{{ $libro->anio_publicacion }}</td>
                    <td>{{ $libro->paginas ?? '-' }}</td>
                    <td>{{ $libro->sinopsis ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        No hay libros registrados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection