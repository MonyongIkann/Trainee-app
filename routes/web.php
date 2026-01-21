<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TraineeTaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function () {
    
    Route::get('/dashboard', [TraineeTaskController::class, 'dashboard'])->name('dashboard');

    
    Route::get('/tasks/create', [TraineeTaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [TraineeTaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{id}/edit', [TraineeTaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{id}', [TraineeTaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{id}', [TraineeTaskController::class, 'destroy'])->name('tasks.destroy');
    
   
    Route::post('/tasks/{id}/status', [TraineeTaskController::class, 'updateStatus'])->name('tasks.updateStatus');
    Route::post('/tasks/{id}/confirm', [TraineeTaskController::class, 'confirmCompletion'])->name('tasks.confirm');
    Route::post('/tasks/bulk-delete', [TraineeTaskController::class, 'bulkDelete'])->name('tasks.bulkDelete');

   
    Route::get('/tasks/export', [TraineeTaskController::class, 'export'])->name('tasks.export');
    Route::post('/tasks/import', [TraineeTaskController::class, 'import'])->name('tasks.import');

   
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';