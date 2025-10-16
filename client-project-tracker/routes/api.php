<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('clients', \App\Http\Controllers\ClientController::class);
    Route::apiResource('projects', \App\Http\Controllers\ProjectController::class);
    Route::get('progress', [\App\Http\Controllers\ProjectProgressController::class, 'index']);
    Route::post('progress', [\App\Http\Controllers\ProjectProgressController::class, 'store']);
    Route::get('progress/{projectProgress}', [\App\Http\Controllers\ProjectProgressController::class, 'show']);
    Route::put('progress/{projectProgress}', [\App\Http\Controllers\ProjectProgressController::class, 'update']);
    Route::delete('progress/{projectProgress}', [\App\Http\Controllers\ProjectProgressController::class, 'destroy']);
});
