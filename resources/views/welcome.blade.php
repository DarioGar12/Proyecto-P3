
@extends('layouts.sistema')

@section('title', 'Bienvenido')

@section('content')

<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow"><span class="eyebrow-dot"></span> Plataforma de gestión</span>
        <h1>Productos y solicitudes,<br><span>más fáciles de gestionar.</span></h1>
        <p>Administra productos y solicitudes desde un solo lugar, con herramientas claras para cada persona.</p>

        @guest
            <div class="welcome-buttons">
                <a href="{{ route('register') }}" class="button">
                    Crear una cuenta <span aria-hidden="true">→</span>
                </a>
                <a href="{{ route('login') }}" class="button secondary">
                    Ya tengo una cuenta
                </a>
            </div>
        @endguest

        @auth
            <a href="{{ route('dashboard') }}" class="button">
                Ir a mi panel <span aria-hidden="true">→</span>
            </a>
        @endauth

        <div class="hero-note">
            <span class="hero-note-mark" aria-hidden="true">✓</span>
            <span>Acceso seguro y funciones según tu rol</span>
        </div>
    </div>
</section>

<section class="feature-grid" aria-label="Herramientas de la plataforma">
    <article class="feature-card">
        <span class="feature-index">01 / CATÁLOGO</span>
        <h2>Productos organizados</h2>
        <p>Consulta y administra la información de tus productos desde un listado claro.</p>
    </article>
    <article class="feature-card">
        <span class="feature-index">02 / SEGUIMIENTO</span>
        <h2>Solicitudes visibles</h2>
        <p>Registra solicitudes y sigue su estado a medida que avanzan.</p>
    </article>
    <article class="feature-card">
        <span class="feature-index">03 / ACCESO</span>
        <h2>Un espacio para cada rol</h2>
        <p>Las herramientas disponibles se adaptan al tipo de usuario.</p>
    </article>
</section>

@endsection
