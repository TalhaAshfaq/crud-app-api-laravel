<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\PasswordResetLinkController;    



Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');
Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');
 
Route::get('/tasks', [UserController::class, 'tasks'])
        ->name('tasks')->middleware('is_login');        

Route::post('/store', [RegisteredUserController::class, 'store'])
        ->name('store');

Route::get('/add', [UserController::class, 'add'])
        ->name('add')->middleware('is_login');

Route::post('/update/{id}', [UserController::class, 'update'])
        ->name('update');        

Route::get('/edit/{id}', [UserController::class, 'edit'])
        ->name('edit')->middleware('is_login');
Route::get('/delete/{id}', [UserController::class, 'delete'])
        ->name('delete')->middleware('is_login');
Route::post('/store', [UserController::class, 'store'])
        ->name('store');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {   
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
});

require __DIR__.'/auth.php';
// This includes auth routes 
// Inside routes/auth.php, there's a logout route defined like:
// Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
//    ->name('logout');