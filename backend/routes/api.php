<?php
 
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FavoriteController;
 
// Satu-satunya endpoint publik.
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
 
// Semua endpoint lain wajib token.
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
 
    Route::get('/user', function (Request $request) {
        return $request->user();    
    });
 
    Route::apiResource('books', BookController::class);

    Route::post('/books/{book}/favorite', [FavoriteController::class, 'store']);

    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::delete('/books/{book}/favorite', [FavoriteController::class, 'destroy']);
});