<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\EmployeeController;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/departments', [DepartmentController::class, 'index']);
Route::post('/departments/store', [DepartmentController::class, 'store']);
Route::post('/departments/update/{id}', [DepartmentController::class, 'update']);
Route::get('/departments/delete/{id}', [DepartmentController::class, 'delete']);

Route::get('/employees', [EmployeeController::class, 'index']);
Route::post('/employees/store', [EmployeeController::class, 'store']);
Route::post('/employees/update/{id}', [EmployeeController::class, 'update']);
Route::get('/employees/delete/{id}', [EmployeeController::class, 'delete']);

Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);