<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
<<<<<<< HEAD
=======
use Illuminate\Validation\Rule;
use Illuminate\View\View;
>>>>>>> 73a7ab8 (Avance final de funcionalidades de productos y solicitudes)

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
        return view('admin.productos.create', [
            'producto' => new Producto,
            'estados' => Producto::ESTADOS,
        ]);
    }

    public function editarProducto(Producto $producto): View
    {
        return view('admin.productos.create', [
            'producto' => $producto,
            'estados' => Producto::ESTADOS,
        ]);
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

    public function actualizarProducto(Request $request, Producto $producto): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'precio' => ['required', 'numeric', 'min:0'],
            'descripcion' => ['required', 'string', 'max:2000'],
            'estado' => ['required', Rule::in(Producto::ESTADOS)],
        ]);

        $producto->update($datos);

        return redirect()
            ->route('admin.productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function eliminarProducto(Producto $producto): RedirectResponse
    {
        $producto->delete();

        return redirect()
            ->route('admin.productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }
}
