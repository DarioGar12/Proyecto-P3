
@extends('layouts.sistema')

@section('title', 'Productos')

@section('content')

<h2>Listado de productos</h2>

<a href="{{ route('admin.productos.create') }}" class="button">
    Registrar producto
</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Estado</th>
        </tr>
    </thead>

    <tbody>

        @foreach($productos as $producto)

            <tr>
                <td>{{ $producto['id'] }}</td>
                <td>{{ $producto['nombre'] }}</td>
                <td>S/ {{ number_format($producto['precio'], 2) }}</td>
                <td>{{ $producto['estado'] }}</td>
            </tr>

        @endforeach

    </tbody>
</table>

@endsection
