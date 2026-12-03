
@extends('layouts.sistema')

@php($isEditing = $producto->exists)

@section('title', $isEditing ? 'Editar producto' : 'Registrar producto')

@section('content')

<div class="page-heading">
    <span class="eyebrow">CATÁLOGO</span>
    <h2>{{ $isEditing ? 'Editar producto' : 'Registrar producto' }}</h2>
    <p>{{ $isEditing ? 'Actualiza la información y disponibilidad del producto.' : 'Completa los datos para agregar un producto al catálogo.' }}</p>
</div>

<div class="form-container">
    <div class="form-heading">
        <span class="form-kicker">{{ $isEditing ? 'ACTUALIZACIÓN' : 'NUEVO REGISTRO' }}</span>
        <h3>Información del producto</h3>
    </div>

    <form method="POST" action="{{ $isEditing ? route('admin.productos.update', $producto) : route('admin.productos.store') }}">
        @csrf
        @if($isEditing)
            @method('PUT')
        @endif

        <label for="nombre">Nombre del producto</label>
        <input type="text" name="nombre"
            id="nombre" value="{{ old('nombre', $producto->nombre) }}" required>

        @error('nombre')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="precio">Precio</label>
        <input type="number" name="precio"
            id="precio" step="0.01" min="0" value="{{ old('precio', $producto->precio) }}" required>

        @error('precio')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="descripcion">Descripción</label>
        <textarea name="descripcion" id="descripcion" required>{{ old('descripcion', $producto->descripcion) }}</textarea>

        @error('descripcion')
            <p class="error">{{ $message }}</p>
        @enderror

<<<<<<< HEAD
        <button type="submit">Validar formulario</button>
=======
        @if($isEditing)
            <label for="estado">Estado</label>
            <select name="estado" id="estado" required>
                @foreach($estados as $estado)
                    <option value="{{ $estado }}" @selected(old('estado', $producto->estado) === $estado)>
                        {{ $estado }}
                    </option>
                @endforeach
            </select>

            @error('estado')
                <p class="error">{{ $message }}</p>
            @enderror
        @endif

        <button type="submit" class="button button-full">
            {{ $isEditing ? 'Guardar cambios' : 'Guardar producto' }}
            <span aria-hidden="true">→</span>
        </button>
>>>>>>> 73a7ab8 (Avance final de funcionalidades de productos y solicitudes)

    </form>

</div>

@endsection
