<h2>Iniciar sesión</h2>
<form method="POST" action="{{ route('login') }}">
    @csrf
    <label>Correo electrónico</label>
    <input type="email" name="email" value="{{ old('email') }}" required>
    @error('email') <small>{{ $message }}</small> @enderror
    <label>Contraseña</label>
    <input type="password" name="password" required>
    @error('password') <small>{{ $message }}</small> @enderror
    <button type="submit">Ingresar</button>
</form>
<a href="{{ route('register') }}">Crear cuenta</a>