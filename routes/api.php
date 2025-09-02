<?php

use App\Http\Controllers\Api\AuthController;

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\RecipeController;
use App\Http\Controllers\Api\DoctorController;

use Illuminate\Support\Facades\Route;

use App\http\Controllers\Api\UserController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

 Route::post('/doctors', [DoctorController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/appointments', [AppointmentController::class, 'index']);
    Route::post('/appointments', [AppointmentController::class, 'store']);
    Route::patch('/appointments/{id}/status', [AppointmentController::class, 'updateStatus']);
    
    Route::get('/recipes', [RecipeController::class, 'index']);
    Route::post('/recipes', [RecipeController::class, 'store']);

    Route::get('/doctors', [DoctorController::class, 'index']);
    Route::get('/doctors/{id}', [DoctorController::class, 'show']);

    Route::post('/profile/update', [UserController::class,'update']);
});

?>