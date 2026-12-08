<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Throwable;

class LibroController extends Controller
{
    // Muestro los libros con sus autores
    public function index()
    {
        $libros = Libro::with('autor')
            ->orderBy('titulo')
            ->get();

        return view('libro.index', compact('libros'));
    }

    // Cargo los autores para el formulario
    public function create()
    {
        $autores = Autor::orderBy('apellidos')
            ->orderBy('nombre')
            ->get();

        return view('libro.create', compact('autores'));
    }

    // Valido y guardo un libro
    public function store(Request $request)
    {
        $datos = $request->validate([
            'autor_id' => 'required|exists:autors,id',
            'titulo' => 'required|string|max:200',
            'isbn' => [
                'required',
                'unique:libros,isbn',
                'regex:/^([0-9]{10}|[0-9]{13})$/'
            ],
            'anio_publicacion' => 'required|integer|min:1000|max:' . date('Y'),
            'paginas' => 'nullable|integer|min:1',
            'sinopsis' => 'nullable|string|max:2000'
        ], [
            'autor_id.required' => 'Selecciona un autor.',
            'autor_id.exists' => 'El autor no existe.',
            'titulo.required' => 'El título es obligatorio.',
            'isbn.required' => 'El ISBN es obligatorio.',
            'isbn.unique' => 'Este ISBN ya existe.',
            'isbn.regex' => 'El ISBN debe tener 10 o 13 dígitos.',
            'anio_publicacion.required' => 'El año es obligatorio.',
            'anio_publicacion.min' => 'El año debe ser 1000 o posterior.',
            'anio_publicacion.max' => 'El año no puede ser futuro.',
            'paginas.min' => 'Debe tener al menos una página.',
            'sinopsis.max' => 'La sinopsis no puede superar los 2000 caracteres.'
        ]);

        try {
            Libro::create($datos);

            return redirect()->route('libro.index')
                ->with('success', 'Libro registrado correctamente.');

        } catch (QueryException $e) {
            return back()->withInput()
                ->with('error', 'Error en la base de datos.');

        } catch (Throwable $e) {
            return back()->withInput()
                ->with('error', 'No se ha podido guardar el libro.');
        }
    }
}
