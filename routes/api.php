<?php

use App\Http\Controllers\HabitController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use LogsController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');







Route::post('/register', [RegisterController::class, 'register']);

Route::post('/login', [LoginController::class , 'login']);


Route::middleware('auth:sanctum')->group(function () {
        
        Route::get('/habits', [HabitController::class ,'showH']);
        Route::post('/habits', [HabitController::class  ,'store']);
        Route::get('/habits/{habit}', [HabitController::class, 'show']);
        Route::put('/habits/{habit}', [HabitController::class, 'update']);
        Route::delete('/habits/{habit}', [HabitController::class, 'destroy']);

        Route::post('/habits/{id}/logs', [LogsController::class,'store']);
    Route::get('/habits/{id}/logs', [LogsController::class,'index']);
    Route::delete('/habits/{id}/logs/{logId}', [LogsController::class,'destroy']);

});








