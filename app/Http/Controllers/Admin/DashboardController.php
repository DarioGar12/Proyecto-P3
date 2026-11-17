<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin landing page while admin features remain in progress.
     */
    public function index(): View
    {
        return view('admin.dashboard');
    }
}
