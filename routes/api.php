<?php

use App\Http\Controllers\ApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/videojocs', [ApiController::class, 'index']);
Route::get('/videojocs/{id}', [ApiController::class, 'show']);
Route::post('/videojocs', [ApiController::class, 'store']);
Route::delete('/videojocs/{id}', [ApiController::class, 'destroy']);
