<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TaskController::class, 'index']);  //

Route::post('/tasks', [TaskController::class, 'store']);

Route::patch('/tasks/{id}/complete', [TaskController::class, 'complete']);
Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);  //route suppimer 

Route::get('/tasks/{id}/edit', [TaskController::class, 'edit']);  //modifier tache
Route::put('/tasks/{id}', [TaskController::class, 'update']);  //mise a jour tache