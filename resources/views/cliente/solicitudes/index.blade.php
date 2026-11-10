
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

        @foreach($solicitudes as $solicitud)

            <tr>
                <td>{{ $solicitud['id'] }}</td>
                <td>{{ $solicitud['asunto'] }}</td>
                <td>{{ $solicitud['fecha'] }}</td>
                <td>{{ $solicitud['estado'] }}</td>
            </tr>

        @endforeach

    </tbody>

</table>

@endsection
