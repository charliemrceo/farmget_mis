<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CropController;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\ProduceController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VarietyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user()->load('role'));
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('roles', RoleController::class);
    Route::apiResource('users', UserController::class);
    Route::apiResource('produces', ProduceController::class);
    Route::apiResource('farmers', FarmerController::class);
    Route::apiResource('crops', CropController::class);
    Route::apiResource('varieties', VarietyController::class);

    Route::post('/create-role', [RoleController::class, 'store']);
    Route::get('/read-roles', [RoleController::class, 'index']);
    Route::get('/read-role/{role}', [RoleController::class, 'show']);
    Route::match(['put', 'patch', 'post'], '/update-role/{role}', [RoleController::class, 'update']);
    Route::delete('/delete-role/{role}', [RoleController::class, 'destroy']);

    Route::post('/create-user', [UserController::class, 'store']);
    Route::get('/read-users', [UserController::class, 'index']);
    Route::get('/read-user/{user}', [UserController::class, 'show']);
    Route::match(['put', 'patch', 'post'], '/update-user/{user}', [UserController::class, 'update']);
    Route::delete('/delete-user/{user}', [UserController::class, 'destroy']);

    Route::post('/create-produce', [ProduceController::class, 'store']);
    Route::get('/read-produces', [ProduceController::class, 'index']);
    Route::get('/read-produce/{produce}', [ProduceController::class, 'show']);
    Route::match(['put', 'patch', 'post'], '/update-produce/{produce}', [ProduceController::class, 'update']);
    Route::delete('/delete-produce/{produce}', [ProduceController::class, 'destroy']);

    Route::post('/create-addFarmer', [FarmerController::class, 'store']);
    Route::get('/read-addFarmers', [FarmerController::class, 'index']);
    Route::get('/read-addFarmer/{farmer}', [FarmerController::class, 'show']);
    Route::match(['put', 'patch', 'post'], '/update-addFarmer/{farmer}', [FarmerController::class, 'update']);
    Route::delete('/delete-addFarmer/{farmer}', [FarmerController::class, 'destroy']);
});
