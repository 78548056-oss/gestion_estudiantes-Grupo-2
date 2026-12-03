<label>Nombre</label>
<input name="nombre" value="{{ old('nombre', $estudiante->nombre ?? '') }}" required>
@error('nombre')
    <small style="color: red;">{{ $message }}</small>
@enderror
<br>

<label>Apellido</label>
<input name="apellido" value="{{ old('apellido', $estudiante->apellido ?? '') }}" required>
@error('apellido')
    <small style="color: red;">{{ $message }}</small>
@enderror
<br>

<label>Email</label>
<input type="email" name="email" value="{{ old('email', $estudiante->email ?? '') }}" required>
@error('email')
    <small style="color: red;">{{ $message }}</small>
@enderror
<br>

<label>Teléfono</label>
<input type="tel" name="telefono" value="{{ old('telefono', $estudiante->telefono ?? '') }}" maxlength="20">
@error('telefono')
    <small style="color: red;">{{ $message }}</small>
@enderror
<br>

<label>Carrera</label>
<select name="carrera" required>
    <option value="">Seleccione una carrera</option>
    <option value="Diseño y Programación Web" {{ old('carrera', $estudiante->carrera ?? '') == 'Diseño y Programación Web' ? 'selected' : '' }}>
        Diseño y Programación Web
    </option>
    <option value="Contabilidad" {{ old('carrera', $estudiante->carrera ?? '') == 'Contabilidad' ? 'selected' : '' }}>
        Contabilidad
    </option>
    <option value="Prótesis Dental" {{ old('carrera', $estudiante->carrera ?? '') == 'Prótesis Dental' ? 'selected' : '' }}>
        Prótesis Dental
    </option>
</select>
@error('carrera')
    <small style="color: red;">{{ $message }}</small>
@enderror
<br>

<label>Ciclo</label>
<input type="number" name="ciclo" min="1" max="12" value="{{ old('ciclo', $estudiante->ciclo ?? '') }}" required>
@error('ciclo')
    <small style="color: red;">{{ $message }}</small>
@enderror
<br>