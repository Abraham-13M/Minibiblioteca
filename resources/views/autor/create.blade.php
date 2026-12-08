@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Registrar autor</h1>

    <form action="{{ route('autor.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control"
                   value="{{ old('nombre') }}" required>
            @error('nombre')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Apellidos</label>
            <input type="text" name="apellidos" class="form-control"
                   value="{{ old('apellidos') }}" required>
            @error('apellidos')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Nacionalidad</label>
            <input type="text" name="nacionalidad" class="form-control"
                   value="{{ old('nacionalidad') }}">
            @error('nacionalidad')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento" class="form-control"
                   value="{{ old('fecha_nacimiento') }}">
            @error('fecha_nacimiento')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">
            Guardar autor
        </button>

        <a href="{{ route('autor.index') }}" class="btn btn-secondary">
            Volver
        </a>
    </form>
</div>
@endsection