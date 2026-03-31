<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourrierEntrantController;
use App\Http\Controllers\CourrierSortantController;
use App\Http\Controllers\RechercheController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ServiceController;

Route::middleware('guest:utilisateur')->group(function () {
    Route::get('/',       [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login',  [AuthController::class, 'showLogin']);
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth.utilisateur')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/courriers/recherche', [RechercheController::class, 'index'])->name('courriers.recherche');

    Route::prefix('courriers/entrants')->name('courriers.entrants.')->group(function () {
        Route::get('/',              [CourrierEntrantController::class, 'index'])->name('index');
        Route::get('/create',        [CourrierEntrantController::class, 'create'])->name('create');
        Route::post('/',             [CourrierEntrantController::class, 'store'])->name('store');
        Route::get('/{id}',          [CourrierEntrantController::class, 'show'])->name('show');
        Route::get('/{id}/edit',     [CourrierEntrantController::class, 'edit'])->name('edit');
        Route::put('/{id}',          [CourrierEntrantController::class, 'update'])->name('update');
        Route::delete('/{id}',       [CourrierEntrantController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/imputer', [CourrierEntrantController::class, 'imputer'])->name('imputer');
    });

    Route::prefix('courriers/sortants')->name('courriers.sortants.')->group(function () {
        Route::get('/',          [CourrierSortantController::class, 'index'])->name('index');
        Route::get('/create',    [CourrierSortantController::class, 'create'])->name('create');
        Route::post('/',         [CourrierSortantController::class, 'store'])->name('store');
        Route::get('/{id}',      [CourrierSortantController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [CourrierSortantController::class, 'edit'])->name('edit');
        Route::put('/{id}',      [CourrierSortantController::class, 'update'])->name('update');
        Route::delete('/{id}',   [CourrierSortantController::class, 'destroy'])->name('destroy');
    });

    Route::get('/rapports', [RapportController::class, 'index'])->name('rapports.index');

    Route::middleware('auth.utilisateur:Admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('utilisateurs', UserController::class)->except(['show']);
        Route::patch('utilisateurs/{utilisateur}/toggle', [UserController::class, 'toggleActif'])->name('utilisateurs.toggle');
        Route::resource('services', ServiceController::class)->except(['show']);
    });
});