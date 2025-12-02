<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('welcome'); });

Route::middleware('auth')->group(function () {
    
    // DASHBOARD
    Route::get('/dashboard', [TicketController::class, 'index'])->name('dashboard');

    // USER MANAGEMENT
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // TICKET MANAGEMENT (PDF & CRUD)
    Route::get('/tickets/export', [TicketController::class, 'exportPdf'])->name('tickets.export');
    Route::get('/tickets/{ticket}/export', [TicketController::class, 'exportOnePdf'])->name('tickets.exportOne');
    
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    
    Route::get('/tickets/{ticket}/edit', [TicketController::class, 'edit'])->name('tickets.edit');
    Route::put('/tickets/{ticket}', [TicketController::class, 'update'])->name('tickets.update');
    Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');
    
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';