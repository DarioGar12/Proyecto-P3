@extends('layouts.sistema')

@section('title', 'Gestión de solicitudes')

@section('content')

<div class="page-heading">
    <span class="eyebrow">ATENCIÓN AL CLIENTE</span>
    <h2>Solicitudes</h2>
    <p>Revisa los detalles y mantén actualizado el estado de cada solicitud.</p>
</div>

<div class="table-card">
    <div class="table-scroll">
        <table class="data-table request-table">
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th>Asunto</th>
                    <th>Descripción</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Actualizar</th>
                </tr>
            </thead>

            <tbody>
                @forelse($solicitudes as $solicitud)
                    <tr>
                        <td>
                            <span class="table-primary">{{ $solicitud->user->name }}</span>
                            <span class="table-secondary">{{ $solicitud->user->email }}</span>
                        </td>
                        <td class="table-primary">{{ $solicitud->asunto }}</td>
                        <td class="request-description">{{ $solicitud->descripcion }}</td>
                        <td class="table-secondary">{{ $solicitud->created_at->format('d/m/Y') }}</td>
                        <td>
                            <span class="status-badge status-{{ str_replace('_', '-', $solicitud->estado) }}">
                                <span class="status-dot"></span>{{ ucfirst(str_replace('_', ' ', $solicitud->estado)) }}
                            </span>
                        </td>
                        <td>
                            <form class="table-actions" method="POST"
                                action="{{ route('admin.solicitudes.update', $solicitud) }}">
                                @csrf
                                @method('PATCH')

                                <label class="visually-hidden" for="estado-{{ $solicitud->id }}">
                                    Nuevo estado
                                </label>
                                <select id="estado-{{ $solicitud->id }}" name="estado" required>
                                    @foreach($estados as $estado)
                                        <option value="{{ $estado }}" @selected($solicitud->estado === $estado)>
                                            {{ ucfirst(str_replace('_', ' ', $estado)) }}
                                        </option>
                                    @endforeach
                                </select>

                                <button type="submit" class="button-small">Guardar</button>

                                @error('estado')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="table-empty">Todavía no hay solicitudes para mostrar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="pagination">
    {{ $solicitudes->links() }}
</div>

@endsection
