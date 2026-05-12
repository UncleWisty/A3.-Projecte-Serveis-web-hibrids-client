<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OAuthLoginController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\EnrollmentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/oauth/login', [OAuthLoginController::class, 'create'])->name('oauth.login');
Route::post('/oauth/login', [OAuthLoginController::class, 'store'])->name('oauth.login.store');
Route::post('/oauth/logout', [OAuthLoginController::class, 'destroy'])->name('oauth.logout');

Route::middleware('oauth.api')->group(function () {
    Route::resource('students', StudentController::class);
    Route::resource('courses', CourseController::class);
    Route::resource('teachers', TeacherController::class);
    Route::resource('subjects', SubjectController::class);
    Route::resource('enrollments', EnrollmentController::class);
});
