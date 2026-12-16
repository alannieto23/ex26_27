<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Models\User;


Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

Route::middleware('auth:sanctum')->group(function ()
//Route::middleware('API-KEY')->group(function () 
{

    Route::apiResource('user', UserController::class);

    Route::bind('user', function ($value) {
        return is_numeric($value)
            ? User::findOrFail($value) // Cerca per 'id'
            : User::where('email', $value)->firstOrFail(); // Cerca per 'email'
    });

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);
});
