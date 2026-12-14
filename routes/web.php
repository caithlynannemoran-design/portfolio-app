<?php

use App\Http\Controllers\MessageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');

// Public: limited to 5 messages per minute per visitor.
Route::post('/contact', [MessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

// Owner only: project management and the private inbox.
Route::middleware(['auth', 'owner'])->group(function () {
    Route::get('/projects/manage', [ProjectController::class, 'manage'])->name('projects.manage');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::patch('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    Route::get('/inbox', [MessageController::class, 'inbox'])->name('messages.inbox');
    Route::patch('/messages/{message}/read', [MessageController::class, 'markRead'])->name('messages.read');
});

require __DIR__.'/settings.php';
