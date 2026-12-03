
@extends('layouts.sistema')

@section('title', 'Productos')

@section('content')

<div class="page-heading page-heading-row">
    <div>
        <span class="eyebrow">CATÁLOGO</span>
        <h2>Productos</h2>
        <p>Consulta y administra los productos registrados en el sistema.</p>
    </div>

    <a href="{{ route('admin.productos.create') }}" class="button">
        <span aria-hidden="true">＋</span> Registrar producto
    </a>
</div>

<div class="table-card">
    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

<<<<<<< HEAD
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
=======
                @forelse($productos as $producto)

                    <tr>
                        <td class="table-id">#{{ $producto->id }}</td>
                        <td class="table-primary">{{ $producto->nombre }}</td>
                        <td>S/ {{ number_format((float) $producto->precio, 2) }}</td>
                        <td>
                            <span class="status-badge {{ $producto->estado === 'Disponible' ? 'status-success' : 'status-neutral' }}">
                                <span class="status-dot"></span>{{ $producto->estado }}
                            </span>
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.productos.edit', $producto) }}" class="button button-small secondary">
                                    Editar
                                </a>

                                <form method="POST" action="{{ route('admin.productos.destroy', $producto) }}"
                                    onsubmit="return confirm('¿Seguro que deseas eliminar este producto?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button-small danger">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="table-empty">Aún no hay productos. Registra el primero para comenzar.</td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>
</div>

<div class="pagination">
    {{ $productos->links() }}
</div>
>>>>>>> 73a7ab8 (Avance final de funcionalidades de productos y solicitudes)

@endsection
