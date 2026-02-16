<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ReviewController;
use App\Http\Requests\UserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (UserRequest $request) {
    return $request->user();
});

//public routes
Route::post('register', [AuthController::class,'register']);

Route::post('login', [AuthController::class,'login']);

//protected routes 
Route::post('logout', [AuthController::class, 'logout'])
->middleware('auth:sanctum');

// Route::post ('/books', [BookController::class,'store'])
// ->middleware('auth','librarian');

Route::middleware(['auth:sanctum', 'checkRole:librarian'])->group(function () {
    Route::post('/books', [BookController::class, 'store']);
    Route::put('/books/{id}', [BookController::class, 'update']);
    Route::delete('/books/{id}', [BookController::class, 'destroy']);
});

Route::middleware(['auth:sanctum', 'checkRole:user'])->group(function () {
    Route::post('/reviews', [ReviewController::class, 'store']);
    Route::put('/reviews/{id}', [ReviewController::class, 'update']);
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);
});