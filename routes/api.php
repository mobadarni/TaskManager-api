<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;


Route::patch('tasks/reorder', [TaskController::class, 'reorder'])->name('tasks.reorder');
Route::apiResource('tasks', TaskController::class);
