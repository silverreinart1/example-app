<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\TahvelCookieController;


Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    Route::put('save-tahvel-cookie', [TahvelCookieController::class, 'store'])->name('save.tahvel-cookie');
});
 

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
