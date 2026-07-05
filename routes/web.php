<?php

use App\Http\Controllers\Cabinet\LinkController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RedirectController;
use Illuminate\Support\Facades\Route;

// Root: admins → /admin, users → /dashboard, guests → /login.
Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->is_admin
        ? redirect()->route('filament.admin.pages.dashboard')
        : redirect()->route('dashboard');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Cabinet — link CRUD for the authenticated user.
Route::middleware('auth')->prefix('links')->name('links.')->group(function () {
    Route::get('/', [LinkController::class, 'index'])->name('index');
    Route::get('/create', [LinkController::class, 'create'])->name('create');
    Route::post('/', [LinkController::class, 'store'])->name('store');
    Route::get('/{link}', [LinkController::class, 'show'])->name('show');
    Route::delete('/{link}', [LinkController::class, 'destroy'])->name('destroy');
});

require __DIR__.'/auth.php';

Route::get('/{slug}', RedirectController::class)
    ->where('slug', '[A-Za-z0-9]{6,12}')
    ->name('redirect');
