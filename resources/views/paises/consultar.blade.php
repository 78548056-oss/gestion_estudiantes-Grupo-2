<form method="GET" action="{{ route('paises.consultar') }}">
<label for="pais">Nombre del país</label>
<input id="pais" name="pais" value="{{ request('pais') }}" required>
<button type="submit">Consultar</button>
</form>

@if ($pais)
<h2>{{ $pais['name']['common'] ?? 'Sin nombre' }}</h2>
@php
$capitales = collect($pais['capital'] ?? [])
    ->filter()
    ->implode(', ');
@endphp
<p>Capital: {{ $capitales ?: 'No registrada' }}</p>
<p>Región: {{ $pais['region'] ?? 'No disponible' }}</p>
<p>Población: {{ number_format($pais['population'] ?? 0) }}</p>
@if (!empty($pais['flags']['png']))
<img src="{{ $pais['flags']['png'] }}"
alt="Bandera"
width="180">
@endif

@endif

@if ($errors->any())
<p>{{ $errors->first('pais') }}</p>
@endif
@if ($error)
<p>{{ $error }}</p>
@endif