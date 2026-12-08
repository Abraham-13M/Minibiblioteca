
@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Panel de administración</h1>
    <p>Bienvenido a la Minibiblioteca.</p>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card p-3">
                <h3>Autores</h3>
                <p>Total: {{ $autores }}</p>
                <a href="{{ route('autor.index') }}" class="btn btn-primary">
                    Ver autores
                </a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-3">
                <h3>Libros</h3>
                <p>Total: {{ $libros }}</p>
                <a href="{{ route('libro.index') }}" class="btn btn-primary">
                    Ver libros
                </a>
            </div>
        </div>
    </div>
</div>
@endsection