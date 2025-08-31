<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// ✅ أول ما يفتح الموقع يروح على صفحة login
Route::get('/', function () {
    return redirect()->route('login');
});

// ✅ المسارات بعد تسجيل الدخول
Route::middleware('auth')->group(function () {
    // الصفحة الرئيسية بعد تسجيل الدخول
    Route::get('/dashboard', [TaskController::class, 'index'])->name('dashboard');
    Route::get('/tasks', [TaskController::class , 'index'])->name('tasks.index');
    Route::post('/tasks', [TaskController::class , 'store'])->name('tasks.store');
    Route::get('/tasks/{task}/edit', [TaskController::class , 'edit'])->name('tasks.edit');
    Route::put('/tasks/{task}', [TaskController::class , 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class , 'destroy'])->name('tasks.destroy');
    Route::post('/tasks/filter', [TaskController::class , 'filter'])->name('tasks.filter');
    Route::get('/tasks/sort', [TaskController::class , 'sort'])->name('tasks.sort');

    // البروفايل
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
