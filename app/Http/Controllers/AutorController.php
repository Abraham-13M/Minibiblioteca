<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;
use Throwable;

class AutorController extends Controller
{
    // Muestro los autores ordenados por apellidos y nombre
    public function index()
    {
        $autores = Autor::orderBy('apellidos')
            ->orderBy('nombre')
            ->get();

        return view('autor.index', compact('autores'));
    }

    // Muestro el formulario para crear un autor
    public function create()
    {
        return view('autor.create');
    }

    // Valido y guardo un nuevo autor
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => [
                'required', 'string', 'max:100',
                Rule::unique('autors', 'nombre')
                    ->where('apellidos', $request->apellidos)
            ],
            'apellidos' => 'required|string|max:150',
            'nacionalidad' => 'nullable|string|max:60',
            'fecha_nacimiento' => 'nullable|date|before:today'
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.unique' => 'Este autor ya existe.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'fecha_nacimiento.before' => 'La fecha debe ser anterior a hoy.'
        ]);

        try {
            Autor::create($datos);

            return redirect()->route('autor.index')
                ->with('success', 'Autor registrado correctamente.');

        } catch (QueryException $e) {
            report($e);

            return back()->withInput()
                ->with('error', 'Error en la base de datos.');
        } catch (Throwable $e) {
            return back()->withInput()
                ->with('error', 'No se ha podido guardar el autor.');
        }
    }
}
