<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;


Route::prefix('v1')->group(function () {


        Route::post('/register', [AuthController::class,'register']);
        Route::post('/login', [AuthController::class,'login']);


         //Payment Controller
    // Protected routes (requires Sanctum authentication)
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::post('/logout', [AuthController::class,'logout']);
      

    });

});