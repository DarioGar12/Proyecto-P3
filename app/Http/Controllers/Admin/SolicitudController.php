<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Solicitud;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SolicitudController extends Controller
{
    public function index(): View
    {
        $solicitudes = Solicitud::query()
            ->with('user')
            ->latest()
            ->paginate(10);

        return view('admin.solicitudes.index', [
            'solicitudes' => $solicitudes,
            'estados' => Solicitud::ESTADOS,
        ]);
    }

    public function update(Request $request, Solicitud $solicitud): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', Rule::in(Solicitud::ESTADOS)],
        ]);

        $solicitud->update($datos);

        return redirect()
            ->route('admin.solicitudes.index')
            ->with('success', 'Estado de la solicitud actualizado correctamente.');
    }
}
