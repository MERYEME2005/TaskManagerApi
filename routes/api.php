<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', function (Request $request) {
    return $request->user();
    });
    
    Route::apiResource('tasks', App\Http\Controllers\TaskController::class);
});




