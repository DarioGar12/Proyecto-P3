
@extends('layouts.sistema')

@section('title', 'Bienvenido')

@section('content')

<section class="welcome">

    <h2>Bienvenido a nuestro sistema</h2>

    <p>
        Plataforma de gestión que permite administrar
        productos y solicitudes de manera organizada.
    </p>

    @guest
        <div class="welcome-buttons">

            <a href="{{ route('login') }}" class="button">
                Iniciar sesión
            </a>

            <a href="{{ route('register') }}" class="button secondary">
                Crear cuenta
            </a>

        </div>
    @endguest

    @auth
        <a href="{{ route('dashboard') }}" class="button">
            Ir al sistema
        </a>
    @endauth

</section>

@endsection
