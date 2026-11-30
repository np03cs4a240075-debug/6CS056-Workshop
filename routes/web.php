<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;

// HOME PAGE
Route::get('/', function () {
    return view('welcome');
});

// GUEST ROUTES - Login and Register
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

});

// AUTHENTICATED ROUTES
Route::middleware('auth')->group(function () {

    // STUDENT CRUD
    Route::resource('students', StudentController::class);

    // COURSE CRUD
    Route::resource('courses', CourseController::class);

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});
