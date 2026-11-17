
@extends('layouts.sistema')

@section('title', 'Panel del cliente')

@section('content')

<h2>Panel del cliente</h2>

<p>
    Bienvenido, {{ auth()->user()->name }}.
</p>

<div class="dashboard-grid">

    <div class="dashboard-card">
        <h3>Mis solicitudes</h3>
        <p>Consulta tus solicitudes registradas.</p>

        <a href="{{ route('cliente.solicitudes.index') }}" class="button">
            Ver solicitudes
        </a>
    </div>

    <div class="dashboard-card">
        <h3>Nueva solicitud</h3>
        <p>Completa un formulario para realizar una solicitud.</p>

        <a href="{{ route('cliente.solicitudes.create') }}" class="button">
            Crear solicitud
        </a>
    </div>

</div>

@endsection
