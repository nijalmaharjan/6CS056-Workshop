<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Only visitors who are NOT logged in can see the login and register pages.
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Everything below needs a logged-in user; guests are sent to /login.
Route::middleware('auth')->group(function () {
    // The welcome page links to /dashboard, send it to the course list.
    Route::redirect('/dashboard', '/courses')->name('dashboard');

    // Workshop 5: these must come BEFORE the resource routes,
    // otherwise /students/data and /courses/search would match /students/{student} and /courses/{course}.
    Route::get('/students/data', [StudentController::class, 'data'])->name('students.data');
    Route::get('/courses/search', [CourseController::class, 'search'])->name('courses.search');

    Route::resource('students', StudentController::class);
    Route::resource('courses', CourseController::class);

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
