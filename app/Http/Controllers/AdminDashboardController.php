<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    // Mostrar productos de ejemplo
    public function productos()
    {
        $productos = [
            [
                'id' => 1,
                'nombre' => 'Laptop Lenovo',
                'precio' => 2500,
                'estado' => 'Disponible',
            ],
            [
                'id' => 2,
                'nombre' => 'Mouse Logitech',
                'precio' => 80,
                'estado' => 'Disponible',
            ],
            [
                'id' => 3,
                'nombre' => 'Teclado Mecánico',
                'precio' => 150,
                'estado' => 'Agotado',
            ],
        ];

        return view('admin.productos.index', compact('productos'));
    }

    public function crearProducto()
    {
        return view('admin.productos.create');
    }

    public function guardarProducto(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'precio' => ['required', 'numeric', 'min:0'],
            'descripcion' => ['required', 'string'],
        ]);

        return back()->with(
            'success',
            'Formulario validado correctamente. No se guardaron datos.'
        );
    }
}
