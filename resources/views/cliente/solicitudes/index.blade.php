
@extends('layouts.sistema')

@section('title', 'Mis solicitudes')

@section('content')

<div class="page-heading page-heading-row">
    <div>
        <span class="eyebrow">SEGUIMIENTO</span>
        <h2>Mis solicitudes</h2>
        <p>Consulta tus solicitudes y revisa su estado actual.</p>
    </div>

    <a href="{{ route('cliente.solicitudes.create') }}" class="button">
        <span aria-hidden="true">＋</span> Nueva solicitud
    </a>
</div>

<div class="table-card">
    <div class="table-scroll">
        <table class="data-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Asunto</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody>

<<<<<<< HEAD
        @foreach($solicitudes as $solicitud)

            <tr>
                <td>{{ $solicitud['id'] }}</td>
                <td>{{ $solicitud['asunto'] }}</td>
                <td>{{ $solicitud['fecha'] }}</td>
                <td>{{ $solicitud['estado'] }}</td>
            </tr>

        @endforeach
=======
                @forelse($solicitudes as $solicitud)

                    <tr>
                        <td class="table-id">#{{ $solicitud->id }}</td>
                        <td class="table-primary">{{ $solicitud->asunto }}</td>
                        <td class="table-secondary">{{ $solicitud->created_at->format('d/m/Y') }}</td>
                        <td>
                            <span class="status-badge status-{{ str_replace('_', '-', $solicitud->estado) }}">
                                <span class="status-dot"></span>{{ ucfirst(str_replace('_', ' ', $solicitud->estado)) }}
                            </span>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="4" class="table-empty">Aún no tienes solicitudes. Cuando registres una, aparecerá aquí.</td>
                    </tr>
                @endforelse
>>>>>>> 73a7ab8 (Avance final de funcionalidades de productos y solicitudes)

            </tbody>

        </table>
    </div>
</div>

@endsection
