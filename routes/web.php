<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\IdeaController;
use App\Http\Controllers\MusController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/ideas/create', [IdeaController::class, 'create'])->name('ideas.create');
    Route::post('/ideas', [IdeaController::class, 'store'])->name('ideas.store');
    Route::get('/ideas', [IdeaController::class, 'show'])->name('ideas.show');
    Route::get('/ideas/{idea}/edit', [IdeaController::class, 'edit'])->name('ideas.edit');
    Route::put('/ideas/{idea}', [IdeaController::class, 'update'])->name('ideas.update');
    Route::delete('/ideas/{idea}', [IdeaController::class, 'destroy'])->name('ideas.destroy');

    Route::get('/ideas/{idea}', [IdeaController::class, 'showDetail'])->name('ideas.details');

    Route::get('/admin/ideas', [IdeaController::class, 'adminIndex'])->name('admin.ideas.index');

    Route::post('/admin/ideas/{id}/validate', [IdeaController::class, 'validateIdea'])
        ->name('ideas.validate');

    Route::prefix('admin/users')->name('admin.musers.')->group(function () {
        Route::get('/', [MusController::class, 'index'])->name('show');
        Route::get('/{user}/edit', [MusController::class, 'edit'])->name('edit');
        Route::put('/{user}', [MusController::class, 'update'])->name('update');
        Route::delete('/{user}', [MusController::class, 'destroy'])->name('destroy');
    });
});

require __DIR__.'/auth.php';
