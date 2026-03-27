<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\TagController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Public post routes
Route::get('posts', [PostController::class, 'index']);
Route::get('posts/popular', [PostController::class, 'popular']);
Route::get('posts/recent', [PostController::class, 'recent']);
Route::get('posts/{post}', [PostController::class, 'show']);

// Public tag routes
Route::get('tags', [TagController::class, 'index']);
Route::get('tags/popular', [TagController::class, 'popular']);
Route::get('tags/{tag}', [TagController::class, 'show']);

// Public comment routes
Route::get('posts/{post}/comments', [CommentController::class, 'index']);
Route::get('posts/{post}/comments/{comment}', [CommentController::class, 'show']);

// Protected routes (require JWT authentication)
Route::middleware('auth:api')->group(function () {
    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::get('profile', [AuthController::class, 'profile']);
        Route::put('profile', [AuthController::class, 'updateProfile']);
    });

    // Post routes
    Route::apiResource('posts', PostController::class)->except(['index', 'show']);
    Route::get('user/posts', [PostController::class, 'userPosts']);
    Route::post('posts/{post}/publish', [PostController::class, 'publish']);
    Route::post('posts/{post}/unpublish', [PostController::class, 'unpublish']);

    // Comment routes
    Route::post('posts/{post}/comments', [CommentController::class, 'store']);
    Route::put('posts/{post}/comments/{comment}', [CommentController::class, 'update']);
    Route::delete('posts/{post}/comments/{comment}', [CommentController::class, 'destroy']);
    Route::get('user/comments', [CommentController::class, 'userComments']);

    // Tag routes (admin only - can be restricted further)
    Route::apiResource('tags', TagController::class)->except(['index', 'show']);
});
