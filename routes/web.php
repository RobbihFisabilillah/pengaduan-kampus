<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    // Dashboard Utama
    Route::get('/dashboard', [ReportController::class, 'dashboard'])->name('dashboard');
    Route::get('/home', [ReportController::class, 'dashboard']);

    // CRUD Laporan Lengkap
    Route::resource('reports', ReportController::class);
    
    // Fitur Export
    Route::get('/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/export-excel', [ReportController::class, 'exportExcel'])->name('reports.excel');

    // Profil Akun
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';