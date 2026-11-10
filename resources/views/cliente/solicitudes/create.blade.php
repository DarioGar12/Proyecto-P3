
@extends('layouts.sistema')

@section('title', 'Nueva solicitud')

@section('content')

<h2>Crear nueva solicitud</h2>

<div class="form-container">

    <form method="POST" action="{{ route('cliente.solicitudes.store') }}">
        @csrf

        <label>Asunto</label>

        <input type="text" name="asunto"
            value="{{ old('asunto') }}">

        @error('asunto')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Descripción</label>

        <textarea name="descripcion">{{ old('descripcion') }}</textarea>

        @error('descripcion')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Validar solicitud</button>

    </form>

</div>

@endsection
