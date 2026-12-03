
@extends('layouts.sistema')

@section('title', 'Panel de administrador')

@section('content')

<div class="page-heading">
    <span class="eyebrow">ESPACIO DE ADMINISTRACIÓN</span>
    <h2>Tu panel de control</h2>
    <p>Bienvenido, {{ auth()->user()->name }}. Administra el catálogo y acompaña las solicitudes desde aquí.</p>
</div>

<div class="dashboard-grid">

    <div class="dashboard-card">
        <span class="card-index">01 / CATÁLOGO</span>
        <span class="card-icon" aria-hidden="true">▤</span>
        <h3>Productos</h3>
        <p>Administra los productos del sistema.</p>

        <a href="{{ route('admin.productos.index') }}" class="card-link">
            Ver productos <span aria-hidden="true">→</span>
        </a>
    </div>

    <div class="dashboard-card">
        <span class="card-index">02 / NUEVO REGISTRO</span>
        <span class="card-icon card-icon-warm" aria-hidden="true">＋</span>
        <h3>Registrar producto</h3>
        <p>Agrega un producto al catálogo con sus datos y disponibilidad.</p>

        <a href="{{ route('admin.productos.create') }}" class="card-link">
            Crear producto <span aria-hidden="true">→</span>
        </a>
    </div>

    <div class="dashboard-card">
        <span class="card-index">03 / ATENCIÓN</span>
        <span class="card-icon card-icon-green" aria-hidden="true">↗</span>
        <h3>Solicitudes</h3>
        <p>Revisa las solicitudes de los clientes y actualiza su estado.</p>

        <a href="{{ route('admin.solicitudes.index') }}" class="card-link">
            Ver solicitudes <span aria-hidden="true">→</span>
        </a>
    </div>

</div>

@endsection
