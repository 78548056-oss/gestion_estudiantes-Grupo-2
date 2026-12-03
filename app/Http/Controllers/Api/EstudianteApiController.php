<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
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
        $data = $request->validate(['nombre' => ['required', 'string', 'max:100'], 'apellido' => ['required', 'string', 'max:100'], 'email' => ['required', 'email', 'unique:estudiantes,email'], 'carrera' => ['required', 'string', 'max:150'], 'ciclo' => ['required', 'integer', 'min:1', 'max:6'],]);
        $estudiante = Estudiante::create($data);
        return response()->json(['mensaje' => 'Estudiante registrado', 'data' => $estudiante], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $estudiante = Estudiante::find($id);
        if (!$estudiante) {
            return response()->json(['mensaje' => 'Estudiante no encontrado'], 404);
        }
        return response()->json(['data' => $estudiante], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $estudiante = Estudiante::find($id);

        if (!$estudiante) {
            return response()->json([
                'mensaje' => 'Estudiante no encontrado'
            ], 404);
        }

        $data = $request->validate([
            'nombre' => ['sometimes', 'required', 'string', 'max:100'],
            'apellido' => ['sometimes', 'required', 'string', 'max:100'],
            'email' => [
                'sometimes',
                'required',
                'email',
                'unique:estudiantes,email,' . $estudiante->id
            ],
            'carrera' => ['sometimes', 'required', 'string', 'max:150'],
            'ciclo' => ['sometimes', 'required', 'integer', 'min:1', 'max:6'],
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
    public function destroy(string $id)
    {
        $estudiante = Estudiante::find($id);
        if (!$estudiante) {
            return response()->json(['mensaje' => 'Estudiante no encontrado'], 404);
        }
        $estudiante->delete();
        return response()->json(null, 204);
    }
}
