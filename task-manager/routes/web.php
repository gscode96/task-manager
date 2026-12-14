<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return redirect()->route('tasks.index');
});

// cria todas as rotas RESTful para a entidade Task
Route::resource('tasks', TaskController::class);