<!DOCTYPE html>
<html>

<head>
    <title>Crear Estudiante</title>
</head>

<body>
    <h1>Formulario de Registro de Estudiante</h1>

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

    <form method="POST" action="{{ route('estudiantes.store') }}" novalidate>
    @csrf
    @include('estudiantes._form')
    <button type="submit">Guardar</button>
</form>
</body>

</html>