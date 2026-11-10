
@extends('layouts.sistema')

@section('title', 'Registrar producto')

@section('content')

<h2>Registrar producto</h2>

<div class="form-container">

    <form method="POST" action="{{ route('admin.productos.store') }}">
        @csrf

        <label>Nombre del producto</label>
        <input type="text" name="nombre"
            value="{{ old('nombre') }}">

        @error('nombre')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Precio</label>
        <input type="number" name="precio"
            step="0.01" value="{{ old('precio') }}">

        @error('precio')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Descripción</label>
        <textarea name="descripcion">{{ old('descripcion') }}</textarea>

        @error('descripcion')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Validar formulario</button>

    </form>

</div>

@endsection
