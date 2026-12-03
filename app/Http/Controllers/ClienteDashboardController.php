<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClienteDashboardController extends Controller
{
    public function index()
    {
        return view('cliente.dashboard');
    }

    public function solicitudes()
    {
        $solicitudes = [
            [
                'id' => 1,
                'asunto' => 'Soporte técnico',
                'fecha' => '2026-11-05',
                'estado' => 'Pendiente',
            ],
            [
                'id' => 2,
                'asunto' => 'Consulta de producto',
                'fecha' => '2026-11-07',
                'estado' => 'Atendida',
            ],
        ];

        return view(
            'cliente.solicitudes.index',
            compact('solicitudes')
        );
    }

    public function crearSolicitud()
    {
        return view('cliente.solicitudes.create');
    }

    public function guardarSolicitud(Request $request)
    {
        $request->validate([
            'asunto' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string'],
        ]);

        return back()->with(
            'success',
            'Formulario validado correctamente. No se guardaron datos.'
        );
    }
}
