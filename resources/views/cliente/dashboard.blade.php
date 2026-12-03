
@extends('layouts.sistema')

@section('title', 'Panel del cliente')

@section('content')

<div class="page-heading">
    <span class="eyebrow">TU ESPACIO PERSONAL</span>
    <h2>Hola, {{ auth()->user()->name }}</h2>
    <p>Consulta tus solicitudes o crea una nueva. Aquí tienes todo lo que necesitas para continuar.</p>
</div>

<div class="dashboard-grid">

    <div class="dashboard-card">
        <span class="card-index">01 / SEGUIMIENTO</span>
        <span class="card-icon card-icon-green" aria-hidden="true">↗</span>
        <h3>Mis solicitudes</h3>
        <p>Revisa tus solicitudes y consulta el estado de cada una.</p>

        <a href="{{ route('cliente.solicitudes.index') }}" class="card-link">
            Ver solicitudes <span aria-hidden="true">→</span>
        </a>
    </div>

    <div class="dashboard-card">
        <span class="card-index">02 / NUEVA SOLICITUD</span>
        <span class="card-icon card-icon-warm" aria-hidden="true">＋</span>
        <h3>Nueva solicitud</h3>
        <p>Cuéntanos qué necesitas y registra tu solicitud en unos pasos.</p>

        <a href="{{ route('cliente.solicitudes.create') }}" class="card-link">
            Crear solicitud <span aria-hidden="true">→</span>
        </a>
    </div>

</div>

@endsection
