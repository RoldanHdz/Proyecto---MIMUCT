<?php

use App\Http\Controllers\Admin\InformacionMuseoController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SalaController;
use App\Http\Controllers\Admin\PiezaController;
use App\Http\Controllers\Admin\AtraccionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\RegistroVisitaController;
use App\Http\Controllers\Admin\ReporteController;
use App\Http\Controllers\Admin\EventoController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'home'])
->middleware('count.visit')
->name('home');

Route::get('/salas', [PublicController::class, 'salasIndex'])->name('public.salas.index');
Route::get('/salas/{sala}', [PublicController::class, 'salaShow'])->name('public.salas.show');

Route::get('/atracciones', [PublicController::class, 'atraccionesIndex'])->name('public.atracciones.index');
Route::get('/eventos', [PublicController::class, 'eventosIndex'])->name('public.eventos.index');

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


//Escaner de piezas
// 1. La ruta que el visitante abrirá para usar el escáner
Route::get('/escaner', [PublicController::class, 'escaner'])->name('public.escaner');
// 2. La ruta que usará JavaScript para pedir los datos de una pieza
Route::get('/api/pieza/{numero_inventario}', [PublicController::class, 'getPiezaData'])->name('public.pieza.data');



Route::middleware('auth')->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/informacion', [InformacionMuseoController::class, 'edit'])->name('informacion.edit');
        Route::put('/informacion', [InformacionMuseoController::class, 'update'])->name('informacion.update');
        Route::resource('usuarios', UserController::class);
        Route::resource('salas', SalaController::class);
        Route::resource('piezas', PiezaController::class);
        Route::get('/piezas/{pieza}/qr', [PiezaController::class, 'generarQr'])->name('piezas.qr');
        Route::patch('/piezas/{pieza}/toggle-visibility', [PiezaController::class, 'toggleVisibility'])->name('piezas.toggleVisibility');
        Route::resource('atracciones', AtraccionController::class) ->parameters(['atracciones' => 'atraccion']);
        Route::resource('/eventos', EventoController::class);
        Route::patch('/eventos/{evento}/toggle-visibility', [EventoController::class, 'toggleVisibility'])->name('eventos.toggleVisibility');
        
        // Rutas para el Registro de Visitas
        Route::get('/registros', [RegistroVisitaController::class, 'index'])->name('registros.index');
        Route::get('/registros/crear', [RegistroVisitaController::class, 'create'])->name('registros.create');
        Route::post('/registros', [RegistroVisitaController::class, 'store'])->name('registros.store');
        Route::patch('/registros/{registro}/finalizar', [RegistroVisitaController::class, 'finish'])->name('registros.finish');
        Route::delete('/registros/{registro}', [RegistroVisitaController::class, 'destroy'])->name('registros.destroy');

        // Rutas para el Dashboard de Reportes
        Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
        Route::get('/reportes/data', [ReporteController::class, 'generarReporte'])->name('reportes.data');
        Route::post('/reportes/pdf', [ReporteController::class, 'exportarPDF'])->name('reportes.pdf');

    });
});

Route::get('/pieza/{numero_inventario}', function ($numero_inventario) {
        return "Mostrando la pieza: " . e($numero_inventario);
        })->name('public.pieza.show');
require __DIR__.'/auth.php';
