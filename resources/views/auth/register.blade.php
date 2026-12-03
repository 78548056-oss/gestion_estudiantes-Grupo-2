<h2>Crear cuenta</h2>
<form method="POST" action="{{ route('register') }}">
    @csrf
    <label>Nombre</label>
    <input name="name" value="{{ old('name') }}" required>
    @error('name') <small>{{ $message }}</small> @enderror
    <label>Correo</label>
    <input type="email" name="email" value="{{ old('email') }}" required>
    @error('email') <small>{{ $message }}</small> @enderror
    <label>Contraseña</label>
    <input type="password" name="password" required>
    <label>Confirmar contraseña</label>
    <input type="password" name="password_confirmation" required>
    @error('password') <small>{{ $message }}</small> @enderror
    <button type="submit">Registrarme</button>
</form>