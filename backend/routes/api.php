<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;

use App\Http\Controllers\UserController;
use App\Http\Controllers\BlogController;

Route::get('/posts', [PostController::class, 'index']);

Route::get('/approved-blogs', [BlogController::class, 'approvedBlogs']);

Route::get('/users', [UserController::class, 'index']);

Route::patch('/posts/{id}/status', [PostController::class, 'updateStatus']);

Route::delete('/users/{id}', [UserController::class, 'destroy']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    // Get authenticated user info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Alias for getting current user profile (optional)
    Route::get('/me', function (Request $request) {
        return response()->json($request->user());
    });

    // Posts routes
    Route::post('/posts', [PostController::class, 'store']);
    Route::get('/posts/mine', [PostController::class, 'myPosts']);

    // Add other protected routes here
});
Route::middleware('auth:sanctum')->put('/profile/update', [AuthController::class, 'update']);

