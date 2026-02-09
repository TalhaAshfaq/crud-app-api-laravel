<?php

   use Illuminate\Support\Facades\Route;
   use App\Http\Controllers\Api\LoginUserController;

   // API routes for LoginUser CRUD operations
   Route::get('/login-users', [LoginUserController::class, 'index']);        // Get all users
   Route::get('/login-users/{id}', [LoginUserController::class, 'show']);    // Get single user
   Route::post('/login-users', [LoginUserController::class, 'store']);       // Create new user
   Route::put('/login-users/{id}', [LoginUserController::class, 'update']);  // Update user
   Route::delete('/login-users/{id}', [LoginUserController::class, 'delete']); // Delete user