
@extends('layouts.sistema')

@section('title', 'Iniciar sesión')

@section('content')

<section class="auth-layout">
    <div class="auth-promo">
        <span class="eyebrow">BIENVENIDO DE NUEVO</span>
        <h1>Tu trabajo,<br><span>en buenas manos.</span></h1>
        <p>Entra a tu espacio y continúa gestionando tus productos y solicitudes con claridad.</p>
        <div class="auth-promo-list">
            <span><b>01</b> Acceso protegido</span>
            <span><b>02</b> Herramientas para tu rol</span>
            <span><b>03</b> Todo en un solo lugar</span>
        </div>
    </div>

    <div class="form-container">
        <div class="form-heading">
            <span class="form-kicker">ACCESO A TU CUENTA</span>
            <h2>Iniciar sesión</h2>
            <p>Ingresa tus datos para continuar.</p>
        </div>

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <label for="email">Correo electrónico</label>
            <input id="email" type="email" name="email"
                value="{{ old('email') }}" autocomplete="email" required>

            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="password">Contraseña</label>
            <input id="password" type="password" name="password"
                autocomplete="current-password" required>

            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit" class="button button-full">Ingresar <span aria-hidden="true">→</span></button>
        </form>

        <p class="form-switch">
            ¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate aquí</a>
        </p>
    </div>
</section>

@endsection
