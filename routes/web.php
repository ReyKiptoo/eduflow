<?php

use App\Http\Controllers\CourseController;
use App\Models\Course;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/courses', [CourseController::class, 'index']);
Route::get('/courses/create', [CourseController::class, 'create']); 
Route::post('/courses', [CourseController::class, 'store']);  
Route::get('/courses/{course}', [CourseController::class, 'show']);
Route::get('/search', [CourseController::class, 'search']);
Route::get('/instructor/{name}', [CourseController::class, 'instructor']);