<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Estudiante;

class EstudianteApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $estudiantes = Estudiante::all();
        return response()->json(['mensaje' => 'Lista de estudiantes', 'data' => $estudiantes], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellido' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:estudiantes,email'],
            'carrera' => ['required', 'in:Diseño y Programación Web,Contabilidad,Prótesis Dental'],
            'ciclo' => ['required', 'integer', 'min:1', 'max:12'],
            'telefono' => ['nullable', 'string', 'max:20'],
        ]);
        $estudiante = Estudiante::create($data);
        return response()->json(['mensaje' => 'Estudiante registrado', 'data' => $estudiante], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Estudiante $estudiante)
    {
        return response()->json(['data' => $estudiante], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Estudiante $estudiante)
    {
        $data = $request->validate([
            'nombre' => ['sometimes', 'required', 'string', 'max:100'],
            'apellido' => ['sometimes', 'required', 'string', 'max:100'],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:150',
                Rule::unique('estudiantes', 'email')->ignore($estudiante->id),
            ],
            'carrera' => ['sometimes', 'required', 'in:Diseño y Programación Web,Contabilidad,Prótesis Dental'],
            'ciclo' => ['sometimes', 'required', 'integer', 'min:1', 'max:12'],
            'telefono' => ['sometimes', 'nullable', 'string', 'max:20'],
        ]);

        $estudiante->update($data);

        return response()->json([
            'mensaje' => 'Estudiante actualizado',
            'data' => $estudiante
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Estudiante $estudiante)
    {
        $estudiante->delete();
        return response()->json(null, 204);
    }
}
