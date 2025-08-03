<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HabitController;
use App\Http\Controllers\HabitTrackingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 🔥 Pindahkan route ini ke atas sebelum resource
    Route::get('/habits/stats', [HabitController::class, 'stats'])->name('habits.stats');

    // Habit CRUD
    Route::resource('habits', HabitController::class);

    // Tracking toggle
    Route::post('/habits/{habit}/toggle-tracking', [HabitTrackingController::class, 'toggle'])->name('habit-tracking.toggle');
});


require __DIR__.'/auth.php';
