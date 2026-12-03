
@extends('layouts.sistema')

@section('title', 'Nueva solicitud')

@section('content')

<div class="page-heading">
    <span class="eyebrow">NUEVO REGISTRO</span>
    <h2>Crear una solicitud</h2>
    <p>Describe brevemente lo que necesitas. Podrás consultar el avance desde tu panel.</p>
</div>

<div class="form-container">
    <div class="form-heading">
        <span class="form-kicker">DETALLES DE LA SOLICITUD</span>
        <h3>Cuéntanos cómo podemos ayudarte</h3>
    </div>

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

        <button type="submit" class="button button-full">
            Enviar solicitud <span aria-hidden="true">→</span>
        </button>

    </form>

</div>

@endsection
