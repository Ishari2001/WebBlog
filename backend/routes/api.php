<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;

use App\Http\Controllers\UserController;
use App\Http\Controllers\BlogController;

use App\Http\Controllers\AdminController;

use App\Http\Controllers\FollowController;



Route::middleware('auth:sanctum')->group(function () {
    // existing follow/unfollow routes
    Route::post('/users/{id}/follow', [FollowController::class, 'follow']);
    Route::delete('/users/{id}/follow', [FollowController::class, 'unfollow']);

    // new route to get authors the user currently follows
    Route::get('/users/followed-authors', [FollowController::class, 'getFollowedAuthors']);
});





Route::post('/admins', [AdminController::class, 'store']);
Route::post('/admin/login', [AdminController::class, 'login']);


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
    $user = $request->user();

    $user->profile_image = $user->profile_image 
        ? asset('storage/' . $user->profile_image)
        : null;

    return response()->json($user);
});


    // Posts routes
    Route::post('/posts', [PostController::class, 'store']);
    Route::get('/posts/mine', [PostController::class, 'myPosts']);

    // Add other protected routes here
});
// ✅ Combine both into a single controller method if needed
Route::middleware('auth:sanctum')->put('/profile/update', [AuthController::class, 'update']);

// ✅ Only use this if you're separately uploading images
Route::middleware('auth:sanctum')->post('/profile/upload-image', [AuthController::class, 'uploadProfileImage']);

Route::middleware('auth:sanctum')->post('/posts', [PostController::class, 'store']);

// Route::post('/profile/upload-image', [AuthController::class, 'uploadProfileImage']);

Route::middleware('auth:sanctum')->group(function () {
    Route::middleware('auth:sanctum')->post('/posts/{id}/like', [PostController::class, 'toggleLike']);

    // other protected routes
});
// Route::post('/posts/{id}/like', [PostController::class, 'incrementLike']);
// Route::delete('/posts/{id}/like', [PostController::class, 'decrementLike']);
Route::middleware('auth:sanctum')->get('/users/liked-posts', [PostController::class, 'likedPosts']);




