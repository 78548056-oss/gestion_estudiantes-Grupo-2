<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudiante;
use Illuminate\Validation\Rule;
use App\Http\Requests\EstudianteRequest;

class EstudianteController extends Controller
{
    public function index()
    {
        $estudiantes = Estudiante::orderBy('apellido')->paginate(10);
        return view('estudiantes.index', compact('estudiantes'));
    }

    public function create()
    {
        return view('estudiantes.create');
    }

    /*public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellido' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:estudiantes,email'],
            'carrera' => ['required', 'in:Diseño y Programación Web, Contabilidad, Prótesis Dental'],
            'ciclo' => ['required', 'integer', 'min:1', 'max:12'],
            'telefono' => ['nullable', 'string', 'max:20'],
        ], [
            'nombre.required' => 'Escribe el nombre del estudiante.',
            'apellido.required' => 'Escribe los apellidos.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'Ingresa un correo válido.',
            'email.unique' => 'Ese correo ya está registrado.',
            'carrera.required' => 'Selecciona una carrera obligatoriamente.',
            'carrera.in' => 'La carrera seleccionada no es válida.',
            'ciclo.min' => 'El ciclo debe ser como mínimo 1.',
            'ciclo.max' => 'El ciclo no puede ser mayor que 12.',
        ]);

        Estudiante::create($validated);
        return redirect()->route('estudiantes.index')
            ->with('success', 'Estudiante registrado correctamente.');
    }*/
    public function store(EstudianteRequest $request)
    {
    $validated = $request->validated();
    Estudiante::create($validated);
    return redirect()->route('estudiantes.index')
    ->with('success', 'Estudiante registrado.');
    }

    public function show(Estudiante $estudiante)
    {
        $estudiante->load(['perfil', 'matriculas', 'cursos']);
        return view('estudiantes.show', compact('estudiante'));
    }

    public function edit(Estudiante $estudiante)
    {
        return view('estudiantes.edit', compact('estudiante'));
    }

    public function update(Request $request, Estudiante $estudiante)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellido' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('estudiantes', 'email')->ignore($estudiante->id)],
            'carrera' => ['required', 'in:Diseño y Programación Web, Contabilidad, Prótesis Dental'],
            'ciclo' => ['required', 'integer', 'min:1', 'max:12'],
        ], [
            'nombre.required' => 'Escribe el nombre del estudiante.',
            'apellido.required' => 'Escribe los apellidos.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'Ingresa un correo válido.',
            'email.unique' => 'Ese correo ya está registrado.',
            'carrera.required' => 'Selecciona una carrera obligatoriamente.',
            'carrera.in' => 'La carrera seleccionada no es válida.',
            'ciclo.min' => 'El ciclo debe ser como mínimo 1.',
            'ciclo.max' => 'El ciclo no puede ser mayor que 12.',
        ]);

        $estudiante->update($validated);
        return redirect()->route('estudiantes.index')
            ->with('success', 'Estudiante actualizado');
    }

    public function destroy(Estudiante $estudiante)
    {
        $estudiante->delete();
        return redirect()->route('estudiantes.index')
            ->with('success', 'Estudiante eliminado.');
    }
}