<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProcurementRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// User Panel Routes (Protected by auth middleware)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [ProcurementRequestController::class, 'index'])
        ->name('user.dashboard');
    
    // Create PR
    Route::get('/create-pr', [ProcurementRequestController::class, 'create'])
        ->name('user.create-pr');
    
    Route::post('/create-pr', [ProcurementRequestController::class, 'store'])
        ->name('user.store-pr');
    
    // PR Details
    Route::get('/pr/{id}', [ProcurementRequestController::class, 'show'])
        ->name('user.pr-details');
    
    // Mark as Received
    Route::post('/pr/{id}/received', [ProcurementRequestController::class, 'markReceived'])
        ->name('user.mark-received');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
