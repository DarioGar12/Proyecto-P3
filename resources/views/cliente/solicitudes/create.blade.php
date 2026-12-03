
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

<<<<<<< HEAD
        <button type="submit">Validar solicitud</button>
=======
        <button type="submit" class="button button-full">
            Enviar solicitud <span aria-hidden="true">→</span>
        </button>
>>>>>>> 73a7ab8 (Avance final de funcionalidades de productos y solicitudes)

    </form>

</div>

@endsection
