<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\DashboardController;


Route::post('/login', [AuthController::class, 'login']);

// just for browser testing
Route::get('/login', function () {
    return response()->json([
        'message' => 'Login using POST request'
    ]);
});


Route::middleware('auth:sanctum')->group(function () {

    // books api
    Route::get('/books', [BookController::class, 'index']);
    Route::post('/books', [BookController::class, 'store']);
    Route::get('/books/{id}', [BookController::class, 'show']);
    Route::put('/books/{id}', [BookController::class, 'update']);
    Route::delete('/books/{id}', [BookController::class, 'destroy']);

    // search books by name (must be before /books/{id} to avoid conflicts)
    Route::get('/books-search', [IssueController::class, 'searchBooks']);

    // issue books api
    Route::post('/issue-books', [IssueController::class, 'store']);
    Route::get('/issue-books', [IssueController::class, 'index']);
    Route::put('/issue-books/{id}', [IssueController::class, 'update']);
    Route::delete('/issue-books/{id}', [IssueController::class, 'destroy']);


    // dashboard api
    Route::get('/dashboard', [DashboardController::class, 'index']);


});
