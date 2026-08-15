<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ChatController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

// Test route
Route::get('/test', function () {
    return [
        'message' => 'Routes working!',
        'user' => Auth::check() ? Auth::user()->toArray() : 'No user',
        'roles' => Auth::check() ? Auth::user()->getRoleNames()->toArray() : [],
    ];
})->name('test');

// Students 
Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/students/get', [StudentController::class, 'getStudents'])->name('students.get');

// Chat
Route::get('/chat/{receiverId}', [ChatController::class, 'index'])->name('chat.index');
Route::post('/chat/send', [ChatController::class, 'sendMessage'])->name('chat.send');

// Courses
Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
Route::get('/courses/{id}/edit', [CourseController::class, 'edit'])->name('courses.edit');
Route::put('/courses/{id}', [CourseController::class, 'update'])->name('courses.update');
Route::post('/courses/{courseId}/assign', [CourseController::class, 'assignStudent'])->name('courses.assign');
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
Route::get('/courses/{courseId}/assign/{studentId}', [CourseController::class, 'assignStudent'])->name('courses.assign');
Route::delete('/courses/{id}', [CourseController::class, 'destroy'])->name('courses.destroy');