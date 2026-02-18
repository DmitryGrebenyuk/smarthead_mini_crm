<?php

use App\Http\Controllers\Admin\TicketsController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'manager'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/widget', function () {
    return view('widget');
})->name('widget');

Route::prefix('admin')->middleware(['auth', 'manager'])->group(function () {
    Route::get('/tickets', [TicketsController::class, 'index'])->name('admin.tickets.index');
    Route::get('/tickets/{ticket}', [TicketsController::class, 'show'])->name('admin.tickets.show');
    Route::post('/tickets/{ticket}/status', [TicketsController::class, 'updateStatus'])->name('admin.tickets.updateStatus');
});

require __DIR__.'/auth.php';
