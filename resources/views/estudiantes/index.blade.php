@extends('layouts.app')

@section('title', 'Listado de Estudiantes')

@section('content')
    <h2>Lista de Estudiantes</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('estudiantes.create') }}">Nuevo estudiante</a>
    <hr>

    @forelse ($estudiantes as $estudiante)
        <article>
            <h3>{{ $estudiante->nombre }} {{ $estudiante->apellido }}</h3>
            <p>{{ $estudiante->email }}</p>
            <p>{{ $estudiante->carrera }} - Ciclo {{ $estudiante->ciclo }}</p>

            <a href="{{ route('estudiantes.show', $estudiante) }}">Ver detalle</a>
            @can('administrar-estudiantes')
                <a href="{{ route('estudiantes.edit', $estudiante) }}">Editar</a>
            @endcan

            @can('administrar-estudiantes')
                <form method="POST" action="{{ route('estudiantes.destroy', $estudiante) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            @endcan
        </article>
        <hr>
    @empty
        <p>No hay estudiantes registrados.</p>
    @endforelse

    {{ $estudiantes->links() }}
@endsection 