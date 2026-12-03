<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard');
    }

    public function productos(): View
    {
        $productos = Producto::query()->latest()->paginate(10);

        return view('admin.productos.index', compact('productos'));
    }

    public function crearProducto(): View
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

    public function guardarProducto(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'precio' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'descripcion' => ['required', 'string', 'max:2000'],
        ]);

        Producto::create([
            ...$datos,
            'estado' => 'Disponible',
        ]);

        return redirect()
            ->route('admin.productos.index')
            ->with('success', 'Producto registrado correctamente.');
    }

    public function actualizarProducto(Request $request, Producto $producto): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'precio' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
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
