<?php

use App\Http\Controllers\ClassRoomController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseStudentController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Route::get('/{name}', function ($name) {
//     return "Hello $name";
// });

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::prefix('students')->as('student.')->controller(StudentController::class)->group(function () {
    Route::get('/', 'index')->name('index');  
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/{student}/show', 'show')->name('show');
    Route::get('/{student}/edit', 'edit')->name('edit');
    Route::put('/{student}/update', 'update')->name('update');
    Route::delete('/{student}/delete', 'destroy')->name('destroy');
});

Route::prefix('classrooms')->as('classroom.')->controller(ClassRoomController::class)->group(function () {
    Route::get('/', 'index')->name('index');  
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/{classroom}/show', 'show')->name('show');
    Route::get('/{classroom}/edit', 'edit')->name('edit');
    Route::put('/{classroom}/update', 'update')->name('update');
    Route::delete('/{classroom}/delete', 'destroy')->name('destroy');
});

Route::prefix('teachers')->as('teacher.')->controller(TeacherController::class)->group(function () {
    Route::get('/', 'index')->name('index');  
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/{teacher}/show', 'show')->name('show');
    Route::get('/{teacher}/edit', 'edit')->name('edit');
    Route::put('/{teacher}/update', 'update')->name('update');
    Route::delete('/{teacher}/delete', 'destroy')->name('destroy');
});

Route::prefix('courses')->as('course.')->controller(CourseController::class)->group(function () {
    Route::get('/', 'index')->name('index');  
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/{course}/show', 'show')->name('show');
    Route::get('/{course}/edit', 'edit')->name('edit');
    Route::put('/{course}/update', 'update')->name('update');
    Route::delete('/{course}/delete', 'destroy')->name('destroy');
});

Route::prefix('courseStudents')->as('courseStudent.')->controller(CourseStudentController::class)->group(function () {
    Route::get('/', 'index')->name('index');  
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/{courseStudent}/show', 'show')->name('show');
    Route::get('/{courseStudent}/edit', 'edit')->name('edit');
    Route::put('/{courseStudent}/update', 'update')->name('update');
    Route::delete('/{courseStudent}/delete', 'destroy')->name('destroy');
});