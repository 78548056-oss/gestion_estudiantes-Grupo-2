@extends('layouts.app')

@section('title', 'Editar estudiante')

@section('content')
    @if ($errors->any())
        <div>
            <p>Revisa estos datos:</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('estudiantes.update', $estudiante) }}" novalidate>
    @csrf
    @method('PUT')
    @include('estudiantes._form')
    <button type="submit">Actualizar</button>
</form>
@endsection