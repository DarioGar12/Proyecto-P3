
@extends('layouts.sistema')

@section('title', 'Mis solicitudes')

@section('content')

<h2>Mis solicitudes</h2>

<a href="{{ route('cliente.solicitudes.create') }}" class="button">
    Nueva solicitud
</a>

<table>

    <thead>
        <tr>
            <th>ID</th>
            <th>Asunto</th>
            <th>Fecha</th>
            <th>Estado</th>
        </tr>
    </thead>

    <tbody>

        @forelse($solicitudes as $solicitud)

            <tr>
                <td>{{ $solicitud->id }}</td>
                <td>{{ $solicitud->asunto }}</td>
                <td>{{ $solicitud->created_at->format('d/m/Y') }}</td>
                <td>{{ ucfirst($solicitud->estado) }}</td>
            </tr>

        @empty
            <tr>
                <td colspan="4">Aún no tienes solicitudes registradas.</td>
            </tr>
        @endforelse

    </tbody>

</table>

{{ $solicitudes->links() }}

@endsection
