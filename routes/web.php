
<?php

<<<<<<< HEAD
=======
use App\Http\Controllers\Admin\SolicitudController as AdminSolicitudController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Cliente\DashboardController as ClienteDashboardController;
use App\Http\Controllers\Cliente\SolicitudController;
use App\Http\Controllers\DashboardController;
>>>>>>> 73a7ab8 (Avance final de funcionalidades de productos y solicitudes)
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ClienteDashboardController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'loginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');

    Route::get('/register', [AuthController::class, 'registerForm'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.post');

});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/dashboard', DashboardController::class)
    ->middleware('auth')
    ->name('dashboard');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard',
            [AdminDashboardController::class, 'index']
        )->name('dashboard');

        Route::get('/productos',
            [AdminDashboardController::class, 'productos']
        )->name('productos.index');

        Route::get('/productos/crear',
            [AdminDashboardController::class, 'crearProducto']
        )->name('productos.create');

        Route::post('/productos',
            [AdminDashboardController::class, 'guardarProducto']
        )->name('productos.store');

        Route::get('/productos/{producto}/editar',
            [AdminDashboardController::class, 'editarProducto']
        )->name('productos.edit');

        Route::put('/productos/{producto}',
            [AdminDashboardController::class, 'actualizarProducto']
        )->name('productos.update');

        Route::delete('/productos/{producto}',
            [AdminDashboardController::class, 'eliminarProducto']
        )->name('productos.destroy');

        Route::get('/solicitudes',
            [AdminSolicitudController::class, 'index']
        )->name('solicitudes.index');

        Route::patch('/solicitudes/{solicitud}',
            [AdminSolicitudController::class, 'update']
        )->name('solicitudes.update');

    });

Route::middleware(['auth', 'role:cliente'])
    ->prefix('cliente')
    ->name('cliente.')
    ->group(function () {

        Route::get('/dashboard',
            [ClienteDashboardController::class, 'index']
        )->name('dashboard');

        Route::get('/solicitudes',
            [ClienteDashboardController::class, 'solicitudes']
        )->name('solicitudes.index');

        Route::get('/solicitudes/crear',
            [ClienteDashboardController::class, 'crearSolicitud']
        )->name('solicitudes.create');

        Route::post('/solicitudes',
            [ClienteDashboardController::class, 'guardarSolicitud']
        )->name('solicitudes.store');

    });
