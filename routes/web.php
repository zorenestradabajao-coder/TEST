<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;

Route::get('/', fn() => redirect('/login'));

/*
REGISTER
*/
Route::get('/register', [AuthController::class, 'register']);
Route::post('/register-user', [AuthController::class, 'registerUser']);

/*
LOGIN
*/
Route::get('/login', [AuthController::class, 'login']);
Route::post('/login-user', [AuthController::class, 'loginUser']);

/*
LOGOUT
*/
Route::get('/logout', [AuthController::class, 'logout']);

/*
TODO
*/
Route::get('/dashboard', [TaskController::class, 'dashboard']);
Route::post('/add-task', [TaskController::class, 'addTask']);
Route::get('/edit-task/{id}', [TaskController::class, 'editTask']);
Route::post('/update-task/{id}', [TaskController::class, 'updateTask']);
Route::get('/delete-task/{id}', [TaskController::class, 'deleteTask']);