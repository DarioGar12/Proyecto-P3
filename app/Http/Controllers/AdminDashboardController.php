<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        return view('admin.productos.create');
    }

    public function guardarProducto(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'precio' => ['required', 'numeric', 'min:0'],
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
}
