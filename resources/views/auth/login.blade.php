
@extends('layouts.sistema')

@section('title', 'Iniciar sesión')

@section('content')

<div class="form-container">

    <h2>Iniciar sesión</h2>
    <p>Ingresa tus credenciales para acceder al sistema.</p>

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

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

        <button type="submit">Ingresar</button>
    </form>

    <p>
        ¿No tienes cuenta?
        <a href="{{ route('register') }}">Regístrate aquí</a>
    </p>

</div>

@endsection
