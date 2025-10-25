<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });


// Categories
Route::post('login',[AuthController::class,'login']);
Route::post('register',[AuthController::class,'register']);

Route::middleware('auth:api')->group(function(){
    Route::post('logout',[AuthController::class,'logout']);
    Route::get('me',[AuthController::class,'me']);
});

//route categories
Route::controller(CategoryController::class)->group(function () {
    Route::get('/categories', 'index');          // GET all categories
    Route::post('/categories', 'store');         // Create new category
    Route::get('/categories/{category}', 'show'); // Show single category
    Route::put('/categories/{category}', 'update'); // Update category
    Route::delete('/categories/{category}', 'destroy'); // Delete category
});

// Posts
Route::controller(PostController::class)->group(function () {
    Route::get('/posts', 'index');        // GET all posts
    Route::post('/posts', 'store');       // Create new post
    Route::get('/posts/{post}', 'show');  // Show single post
    Route::put('/posts/{post}', 'update'); // Update post
    Route::delete('/posts/{post}', 'destroy'); // Delete post
});

// Comments
Route::controller(CommentController::class)->group(function () {
    Route::get('/comments', 'index');          // GET all comments
    Route::post('/comments', 'store');         // Create new comment
    Route::get('/comments/{comment}', 'show'); // Show single comment
    Route::put('/comments/{comment}', action: 'update'); // Update comment
    Route::delete('/comments/{comment}', 'destroy'); // Delete comment
});
//route user
Route::post('/users/{user}/avatar', [UserController::class, 'uploadAvatar']);
Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{user}', [UserController::class, 'show']);
Route::post('/users', [UserController::class, 'store']);
Route::put('/users/{user}', [UserController::class, 'update']);
Route::delete('/users/{user}', [UserController::class, 'destroy']);

//Route middleware for check admin
Route::middleware(['auth:api', 'role:admin'])->group(function () {
    Route::controller(UserController::class)->group(function () {
        Route::get('/users', 'index');
        Route::delete('/users/{user}', 'destroy');
    });
});
//Route Middleware admin and editor
Route::middleware(['auth:api', 'role:admin,editor'])->group(function () {
    Route::controller(PostController::class)->group(function () {
        Route::post('/posts', 'store');
        Route::put('/posts/{post}', 'update');
    });
});

//route  middleware admin and editor viewer
Route::middleware(['auth:api', 'role:admin,editor,viewer'])->group(function () {
    Route::controller(PostController::class)->group(function () {
        Route::get('/posts', 'index');
        Route::get('/posts/{post}', 'show');
    });
});
