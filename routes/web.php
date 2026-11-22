<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\TeachersController;
use App\Http\Controllers\SubjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/layout', function () {
    return view('layout');
});

// STUDENT
Route::prefix('admin')->group(function () {

    // STUDENT
    Route::get('/student', [StudentController::class, 'index'])
        ->name('admin.student.index');

    Route::post('/student', [StudentController::class, 'store'])
        ->name('admin.student.store');

    // Teachers
    Route::get('/teachers', [TeachersController::class, 'index'])
        ->name('admin.teachers.index');
    Route::post('/teachers', [TeachersController::class, 'store'])
        ->name('admin.teachers.store');

    // Classroom
    Route::get('/classroom', [ClassroomController::class, 'index'])
        ->name('admin.classroom.index');

    Route::post('/classroom', [ClassroomController::class, 'store'])
        ->name('admin.classroom.store');

    // Subjects
    Route::get('/subjects', [SubjectController::class, 'index'])
        ->name('admin.subjects.index');

    Route::post('/subjects', [SubjectController::class, 'store'])
        ->name('admin.subjects.store');
});

// ROUTES LAIN
Route::get('/admin/dashboard', [DashboardController::class, 'index']);

Route::get('/admin/about', [AboutController::class, 'index']);