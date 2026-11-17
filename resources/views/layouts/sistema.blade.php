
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
            Proyecto P3
        </a>

        <nav class="navigation">

            @guest
                <a href="{{ route('home') }}">Inicio</a>
                <a href="{{ route('login') }}">Iniciar sesión</a>
                <a href="{{ route('register') }}">Registrarse</a>
            @endguest

            @auth

                @if(auth()->user()->role === 'admin')

                    <a href="{{ route('admin.dashboard') }}">
                        Dashboard
                    </a>

                    <a href="{{ route('admin.productos.index') }}">
                        Productos
                    </a>

                @elseif(auth()->user()->role === 'cliente')

                    <a href="{{ route('cliente.dashboard') }}">
                        Dashboard
                    </a>

                    <a href="{{ route('cliente.solicitudes.index') }}">
                        Mis solicitudes
                    </a>

                @endif

                <span class="user-name">
                    {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-button">
                        Cerrar sesión
                    </button>
                </form>

            @endauth

        </nav>

    </div>

</header>

<main class="container">

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

</main>

<footer class="footer">

    <p>Proyecto P3 - Lenguaje de Programación III</p>

    <p>Todos los derechos reservados.</p>

</footer>

</body>
</html>
