<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Gestión de Estudiantes')</title>
</head>

<body>
    <div class="container">
        @yield('content')
    </div>
    <header>
        @auth
            <p>Bienvenido, {{ auth()->user()->name }}</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Cerrar sesión</button>
            </form>
        @endauth
        @guest
            <a href="{{ route('login') }}">Iniciar sesión</a>
            <a href="{{ route('register') }}">Registrarse</a>
        @endguest
    </header>
</body>

</html>