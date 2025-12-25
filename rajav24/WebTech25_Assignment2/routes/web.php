<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/welcome', function () {
    return view('welcome');
})->name('welcomepage');


//homepage
Route::get('/homepage', function () {
    return view('homepage');
})->name('homepage'); # Please remember to give your routes the appropriate names specified in the assignment description (hint: use ->name('ROUTE_NAME') like seen here)

// see all tasks page
Route::get('/', [TaskController::class, 'showcase']) ->name('showcasepage');

// see create page
Route::get('/create', function () {
    return view('todolistpage');
})->name('todolistpage');

// see account page
Route::get('/accountpage', function () {
    return view('accountpage');
})->name('accountpage');

// see all info about singular task page
Route::get('/{task}',[TaskController::class, 'showmore'])->name('showmorepage');

// create task route
Route::post('/todolist/create',[TaskController::class, 'create'])->name('createtask');

// see edit page
Route::get('/{task}/edit',[TaskController::class, 'edit'])->name('editpage');

// update task information route
Route::put('/updatepage/{task}',[TaskController::class, 'update'])->name('updatetask');


// write "{task}" since it needs to know which task it needs to delete
// delete task route
Route::delete('/{task}',[TaskController::class, 'delete'])->name('deletetask');

