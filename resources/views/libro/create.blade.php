@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Registrar libro</h1>

    @if($autores->isEmpty())
        <div class="alert alert-warning">
            No hay autores registrados.
            <a href="{{ route('autor.create') }}">
                Registra primero un autor.
            </a>
        </div>
    @else

    <form action="{{ route('libro.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Autor</label>
            <select name="autor_id" class="form-select" required>
                <option value="">Selecciona un autor</option>
                @foreach($autores as $autor)
                    <option value="{{ $autor->id }}"
                        @selected(old('autor_id') == $autor->id)>
                        {{ $autor->nombre }} {{ $autor->apellidos }}
                    </option>
                @endforeach
            </select>
            @error('autor_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="titulo"
                   class="form-control"
                   value="{{ old('titulo') }}" required>
            @error('titulo')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">ISBN</label>
            <input type="text" name="isbn"
                   class="form-control"
                   value="{{ old('isbn') }}" maxlength="13" required>
            @error('isbn')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Año de publicación</label>
            <input type="number" name="anio_publicacion"
                   class="form-control" min="1000"
                   max="{{ date('Y') }}"
                   value="{{ old('anio_publicacion') }}" required>
            @error('anio_publicacion')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Páginas</label>
            <input type="number" name="paginas"
                   class="form-control" min="1"
                   value="{{ old('paginas') }}">
            @error('paginas')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Sinopsis</label>
            <textarea name="sinopsis" class="form-control"
                      maxlength="2000" rows="4">{{ old('sinopsis') }}</textarea>
            @error('sinopsis')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">
            Guardar libro
        </button>

        <a href="{{ route('libro.index') }}"
           class="btn btn-secondary">
            Volver
        </a>
    </form>
    @endif
</div>
@endsection