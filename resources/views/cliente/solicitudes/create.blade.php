
@extends('layouts.sistema')

@section('title', 'Nueva solicitud')

@section('content')

<h2>Crear nueva solicitud</h2>

<div class="form-container">

    <form method="POST" action="{{ route('cliente.solicitudes.store') }}">
        @csrf

        <label for="asunto">Asunto</label>

        <input id="asunto" type="text" name="asunto" maxlength="120"
            value="{{ old('asunto') }}" required>

        @error('asunto')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="descripcion">Descripción</label>

        <textarea id="descripcion" name="descripcion" maxlength="2000"
            required>{{ old('descripcion') }}</textarea>

        @error('descripcion')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Enviar solicitud</button>

    </form>

</div>

@endsection
