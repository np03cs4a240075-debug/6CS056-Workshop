<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {

    // Workshop 5 routes: Keep these before resource routes
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Resource routes
    Route::resource('students', StudentController::class);

    Route::resource('courses', CourseController::class);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
