<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ToDoController;
use App\Http\Middleware\AuthMidd;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

// Show login form
Route::get('/login', [AuthController::class, 'login'])->name('login');

// Handle login form
Route::post('/login', [AuthController::class, 'loginUser'])->name('login.submit');

// Show register form
Route::get('/register', [AuthController::class, 'register'])->name('register');

// Handle register form
Route::post('/register', [AuthController::class, 'registerUser'])->name('register.submit');

// Logout user
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| Dashboard Route
|--------------------------------------------------------------------------
*/

// Show dashboard with todos
Route::get('/dashboard', [AuthController::class, 'dashboard'])
    ->name('dashboard')->middleware(AuthMidd::class);


/*
|--------------------------------------------------------------------------
| Todo Routes
|--------------------------------------------------------------------------
*/

// Show all todos
// Route::get('/todos', [ToDoController::class, 'index'])
//     ->name('todos.index');

// Show create todo form
Route::get('/todos/create', [ToDoController::class, 'create'])
    ->name('todos.create');

// Store new todo
Route::post('/todos', [ToDoController::class, 'store'])
    ->name('todos.store');

// Show edit todo form
Route::get('/todos/{id}/edit', [ToDoController::class, 'edit'])
    ->name('todos.edit');

// Update todo
Route::put('/todos/{id}', [ToDoController::class, 'update'])
    ->name('todos.update');

// Mark todo as completed
Route::put('/todos/{id}/complete', [ToDoController::class, 'complete'])
    ->name('todos.complete');

// Delete todo
Route::delete('/todos/{id}', [ToDoController::class, 'destroy'])
    ->name('todos.destroy');


/*
|--------------------------------------------------------------------------
| Fallback Route
|--------------------------------------------------------------------------
*/

// If URL not found
Route::fallback(function () {
    return redirect()->route('login');
});
