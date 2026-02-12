<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\StudentController;

Route::resource('classrooms', ClassroomController::class);
Route::resource('students', StudentController::class);

Route::get('/', function () {
    return view('welcome');
});
