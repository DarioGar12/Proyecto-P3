
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistema')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

<header class="header">

    <div class="header-content">

        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark">P3</span>
            <span class="brand-copy">
                <strong>Proyecto P3</strong>
                <small>Plataforma de gestión</small>
            </span>
        </a>

        <nav class="navigation" aria-label="Navegación principal">

            @guest
                <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Inicio</a>
                <a class="{{ request()->routeIs('login*') ? 'active' : '' }}" href="{{ route('login') }}">Iniciar sesión</a>
                <a class="{{ request()->routeIs('register*') ? 'active' : '' }}" href="{{ route('register') }}">Registrarse</a>
            @endguest

            @auth

                @if(auth()->user()->role === 'admin')

                    <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        Dashboard
                    </a>

                    <a class="{{ request()->routeIs('admin.productos.*') ? 'active' : '' }}" href="{{ route('admin.productos.index') }}">
                        Productos
                    </a>

                    <a class="{{ request()->routeIs('admin.solicitudes.*') ? 'active' : '' }}" href="{{ route('admin.solicitudes.index') }}">
                        Solicitudes
                    </a>

                @elseif(auth()->user()->role === 'cliente')

                    <a class="{{ request()->routeIs('cliente.dashboard') ? 'active' : '' }}" href="{{ route('cliente.dashboard') }}">
                        Dashboard
                    </a>

                    <a class="{{ request()->routeIs('cliente.solicitudes.*') ? 'active' : '' }}" href="{{ route('cliente.solicitudes.index') }}">
                        Mis solicitudes
                    </a>

                @endif

            @endauth

        </nav>

        @auth
            <div class="account-actions">
                <div class="account-info">
                    <span class="account-name">{{ auth()->user()->name }}</span>
                    <span class="account-role {{ auth()->user()->role === 'admin' ? 'role-admin' : 'role-client' }}">
                        {{ auth()->user()->role === 'admin' ? 'Administrador' : 'Cliente' }}
                    </span>
                </div>

                <form class="nav-logout" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-button">Cerrar sesión</button>
                </form>
            </div>
        @endauth

    </div>

</header>

<main class="container">

    @if(session('success'))
        <div class="alert alert-success" role="status">
            <span class="alert-icon" aria-hidden="true">✓</span>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error" role="alert">
            Revisa los campos marcados e inténtalo de nuevo.
        </div>
    @endif

    @yield('content')

</main>

<footer class="footer">
    <div class="footer-content">
        <span>Proyecto P3 <span class="footer-divider">·</span> Lenguaje de Programación III</span>
        <span>Gestión clara, trabajo organizado.</span>
    </div>
</footer>

</body>
</html>
