<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Course Search
    Route::get(
        'courses/search',
        [CourseController::class, 'search']
    )->name('courses.search');

    // Student Data - Must be before Student Resource
    Route::get(
        '/students/data',
        [StudentController::class, 'data']
    )->name('students.data');

    Route::resource('students', StudentController::class);
    Route::resource('courses', CourseController::class);
});
