<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EstudianteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            'apellido' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:estudiantes,email'],
            'carrera' => ['required', 'in:Diseño y Programación Web,Contabilidad,Prótesis Dental'],
            'ciclo' => ['required', 'integer', 'min:1', 'max:12'],
            'telefono' => ['nullable', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe el nombre del estudiante.',
            'apellido.required' => 'Escribe los apellidos.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'Ingresa un correo válido.',
            'email.unique' => 'Ese correo ya está registrado.',
            'carrera.required' => 'Selecciona una carrera obligatoriamente.',
            'carrera.in' => 'La carrera seleccionada no es válida.',
            'ciclo.required' => 'El ciclo es obligatorio.',
            'ciclo.min' => 'El ciclo debe ser como mínimo 1.',
            'ciclo.max' => 'El ciclo no puede ser mayor que 12.',
        ];
    }
}