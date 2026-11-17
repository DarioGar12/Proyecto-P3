<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show a summary of the authenticated client's requests.
     */
    public function index(Request $request): View
    {
        $cantidadSolicitudes = $request->user()->solicitudes()->count();

        return view('cliente.dashboard', compact('cantidadSolicitudes'));
    }
}
