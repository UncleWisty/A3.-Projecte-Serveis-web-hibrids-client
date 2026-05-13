<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\EnrollmentController;

// Página de inicio: redirige según estado de sesión
Route::get('/', function () {
    return \session('auth.jwt') ? \view('welcome') : \redirect()->route('login');
})->name('home');

// Rutas públicas de autenticación
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/auth/callback', [AuthController::class, 'handleCallback'])->name('auth.callback');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas — requieren JWT válido en sesión
Route::middleware('auth.jwt')->group(function () {
    Route::resource('students', StudentController::class);
    Route::resource('courses', CourseController::class);
    Route::resource('teachers', TeacherController::class);
    Route::resource('subjects', SubjectController::class);
    Route::resource('enrollments', EnrollmentController::class);
});
