
@extends('layouts.sistema')

@section('title', 'Panel de administrador')

@section('content')

<h2>Panel de administrador</h2>

<p>
    Bienvenido, {{ auth()->user()->name }}.
</p>

<div class="dashboard-grid">

    <div class="dashboard-card">
        <h3>Gestión de productos</h3>
        <p>Administra los productos del sistema.</p>

        <a href="{{ route('admin.productos.index') }}" class="button">
            Ver productos
        </a>
    </div>

    <div class="dashboard-card">
        <h3>Registrar producto</h3>
        <p>Accede al formulario de registro.</p>

        <a href="{{ route('admin.productos.create') }}" class="button">
            Crear producto
        </a>
    </div>

</div>

@endsection
