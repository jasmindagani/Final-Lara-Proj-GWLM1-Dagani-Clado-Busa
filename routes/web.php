<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Each member keeps their own routes in routes/modules
    foreach (glob(__DIR__.'/modules/*.php') as $module) {
        require $module;
    }

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('audit-logs', [ReportController::class, 'audit'])->middleware('admin')->name('audit.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

require __DIR__.'/auth.php';
