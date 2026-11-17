
@extends('layouts.sistema')

@section('title', 'Registrarse')

@section('content')

<div class="form-container">

    <h2>Crear una cuenta</h2>

    <form method="POST" action="{{ route('register.post') }}">
        @csrf

        <label>Nombre completo</label>
        <input type="text" name="name"
            value="{{ old('name') }}" required>

        @error('name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Correo electrónico</label>
        <input type="email" name="email"
            value="{{ old('email') }}" required>

        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Contraseña</label>
        <input type="password" name="password" required>

        @error('password')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Confirmar contraseña</label>
        <input type="password"
            name="password_confirmation" required>

        <button type="submit">Registrarse</button>

    </form>

    <p>
        ¿Ya tienes una cuenta?
        <a href="{{ route('login') }}">Inicia sesión</a>
    </p>

</div>

@endsection
