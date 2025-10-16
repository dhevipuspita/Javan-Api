<?php

use App\Http\Controllers\Api\BukuController;
use App\Http\Controllers\Api\KebayaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
// Route::get('/buku', [BukuController::class, 'index']);
// Route::get('/buku/{id}', [BukuController::class, 'show']);
// Route::post('/buku', [BukuController::class, 'store']);
// Route::put('/buku/{id}', [BukuController::class, 'update']);
// Route::delete('/buku/{id}', [BukuController::class, 'destroy']);

Route::apiResource('buku', BukuController::class);
Route::apiResource('kebaya', KebayaController::class);