<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\UserController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('site.layouts.app');
});

Route::resource('courses', CourseController::class);
Route::resource('modules', ModuleController::class);
Route::resource('lessons', LessonController::class);
Route::resource('tasks', TaskController::class);
Route::resource('submissions', SubmissionController::class);
Route::resource('progress', ProgressController::class);
Route::resource('certificates', CertificateController::class);
Route::resource('users', UserController::class);