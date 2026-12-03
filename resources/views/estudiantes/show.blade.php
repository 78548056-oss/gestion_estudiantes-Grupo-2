@extends('layouts.app')

@section('title', 'Detalle del estudiante')

@section('content')
    <h2>Detalle del estudiante</h2>

    <p><strong>Nombre:</strong> {{ $estudiante->nombre }} {{ $estudiante->apellido }}</p>
    <p><strong>Email:</strong> {{ $estudiante->email }}</p>
    @if ($estudiante->telefono)
        <p><strong>Teléfono:</strong> {{ $estudiante->telefono }}</p>
    @endif
    <p><strong>Carrera:</strong> {{ $estudiante->carrera }}</p>
    <p><strong>Ciclo:</strong> {{ $estudiante->ciclo }}</p>

    <hr>

    <h3>Perfil del Estudiante</h3>
    @if($estudiante->perfil)
        <p><strong>Dirección:</strong> {{ $estudiante->perfil->direccion }}</p>
        <p><strong>Contacto de Emergencia:</strong> {{ $estudiante->perfil->contacto_emergencia }}</p>
    @else
        <p>No registra perfil.</p>
    @endif

    <hr>

    <h3>Matrículas</h3>
    @forelse ($estudiante->matriculas as $matricula)
        <p>• Periodo: {{ $matricula->periodo }}</p>
    @empty
        <p>No tiene matrículas registradas.</p>
    @endforelse

    <hr>

    <h3>Cursos Inscritos</h3>
    @forelse ($estudiante->cursos as $curso)
        <p>• {{ $curso->nombre }}</p>
    @empty
        <p>No tiene cursos inscritos.</p>
    @endforelse

    <br>
    <a href="{{ route('estudiantes.index') }}">Volver al listado</a>
@endsection