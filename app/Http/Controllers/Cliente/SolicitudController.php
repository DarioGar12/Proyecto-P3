<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SolicitudController extends Controller
{
    public function create(): View
    {
        return view('cliente.solicitudes.create');
    }

    public function index(Request $request): View
    {
        $solicitudes = $request->user()
            ->solicitudes()
            ->latest()
            ->paginate(10);

        return view('cliente.solicitudes.index', compact('solicitudes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'asunto' => ['required', 'string', 'max:120'],
            'descripcion' => ['required', 'string', 'max:2000'],
        ]);

        $request->user()->solicitudes()->create($datos);

        return redirect()
            ->route('cliente.solicitudes.index')
            ->with('success', 'Tu solicitud fue registrada correctamente.');
    }
}
