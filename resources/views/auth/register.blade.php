
@extends('layouts.sistema')

@section('title', 'Registrarse')

@section('content')

<section class="auth-layout">
    <div class="auth-promo">
        <span class="eyebrow">EMPIEZA AQUÍ</span>
        <h1>Organiza todo<br><span>desde el primer día.</span></h1>
        <p>Crea tu cuenta para registrar solicitudes, consultar su avance y tener tu información a mano.</p>
        <div class="auth-promo-list">
            <span><b>01</b> Registro sencillo</span>
            <span><b>02</b> Seguimiento claro</span>
            <span><b>03</b> Tu espacio personal</span>
        </div>
    </div>

    <div class="form-container">
        <div class="form-heading">
            <span class="form-kicker">ÚNETE A PROYECTO P3</span>
            <h2>Crear una cuenta</h2>
            <p>Completa tus datos para comenzar.</p>
        </div>

        <form method="POST" action="{{ route('register.post') }}">
            @csrf

            <label for="name">Nombre completo</label>
            <input id="name" type="text" name="name"
                value="{{ old('name') }}" autocomplete="name" required>

            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="email">Correo electrónico</label>
            <input id="email" type="email" name="email"
                value="{{ old('email') }}" autocomplete="email" required>

            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="password">Contraseña</label>
            <input id="password" type="password" name="password"
                autocomplete="new-password" required>

            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="password_confirmation">Confirmar contraseña</label>
            <input id="password_confirmation" type="password"
                name="password_confirmation" autocomplete="new-password" required>

            <button type="submit" class="button button-full">Crear cuenta <span aria-hidden="true">→</span></button>
        </form>

        <p class="form-switch">
            ¿Ya tienes una cuenta? <a href="{{ route('login') }}">Inicia sesión</a>
        </p>
    </div>
</section>

@endsection
