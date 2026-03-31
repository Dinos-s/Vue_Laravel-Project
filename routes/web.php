<?php

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Users\UserController;
use App\Http\Controllers\Users\UserReportController;
use App\Http\Controllers\Veiculos\VeiculoController;
use App\Http\Controllers\Veiculos\VeiculoReportController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::inertia('/', 'Welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rotas de Usuários
    Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('users.index');

        Route::get('/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/create', [UserController::class, 'store'])->name('users.store');

        Route::get('/{user}', [UserController::class, 'show'])->name('users.show');

        Route::get('/edit/{user}', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/edit/{user}', [UserController::class, 'update'])->name('users.update');

        Route::get('/pass/{user}', [UserController::class, 'pass'])->name('users.pass');
        Route::put('/pass/{user}', [UserController::class, 'updatePass'])->name('users.updatePass');

        Route::delete('/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // Gerar PDF
        Route::get('/gera-pdf/users', [UserReportController::class, 'pdfUsers'])->name('users.pdf-usuarios');

        // Gerar excel
        Route::get('/gera-csv/users', [UserReportController::class, 'csvUsers'])->name('users.csv-usuarios');
    });

    // Rotas de Veículos
    Route::prefix('veiculos')->group(function () {
        Route::get('/', [VeiculoController::class, 'index'])->name('veiculos.index');

        Route::get('/create', [VeiculoController::class, 'create'])->name('veiculos.create');
        Route::post('/create', [VeiculoController::class, 'store'])->name('veiculos.store');

        Route::get('/{veiculo}', [VeiculoController::class, 'show'])->name('veiculos.show');

        Route::get('/edit/{veiculo}', [VeiculoController::class, 'edit'])->name('veiculos.edit');
        Route::put('/edit/{veiculo}', [VeiculoController::class, 'update'])->name('veiculos.update');

        Route::delete('/{veiculo}', [VeiculoController::class, 'destroy'])->name('veiculos.destroy');

        // Gerar PDF
        Route::get('/gera-pdf/veiculos', [VeiculoReportController::class, 'pdfVeiculos'])->name('veiculos.pdf-veiculos');

        // Gerar excel
        Route::get('/gera-csv/veiculos', [VeiculoReportController::class, 'csvVeiculos'])->name('veiculos.csv-veiculos');
    });
});

require __DIR__.'/settings.php';
