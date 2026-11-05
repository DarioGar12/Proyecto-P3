<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema')</title>
    @vite(['resources/css/app.css',
    'resources/js/app.js'])
</head>
<body>
    <header>
        <h1>Nombre del sistema</h1>

        @guest<a href="{{ route('login') }}">Iniciar sesion</a>

        <a href="{{ route('register') }}">Registrarse</a>

        @endguest

        @auth
            @if (auth()->user()->role === 'admin')
            <nav> 
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ route('admin.productos.index') }}">Productos</a>
            </nav>

            @elseif (auth()->user()->role === 'cliente')
            <nav>
                <a href="{{ route('cliente.dashboard') }}">Dashboard</a>
                <a href="{{ route('cliente.solicitudes.index') }}">Mis solicitudes</a>
            </nav>
            @endif

            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit">Cerrar sesion</button>
            </form>

        @endauth
    </header>

    <main>
        @yield('content')
    </main>
    
    <footer>
        <p>Proyecto Individual - Lenguaje de Programacion III</p>
    </footer>
    
</body>
</html>