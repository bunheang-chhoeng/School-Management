<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ScoreController;
use App\Http\Controllers\ParentModelController;
use App\Http\Controllers\DashboardController;

Route::middleware(['auth','role:admin'])->group(function () {

    //Dashboard Routes
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Student Routes
    Route::get('/students', [StudentController::class, 'index']);
    Route::get('/students/create', [StudentController::class, 'create']);
    Route::post('/students/store', [StudentController::class, 'store']);
    Route::get('/students/edit/{id}', [StudentController::class, 'edit']);
    Route::post('/students/update/{id}', [StudentController::class, 'update']);
    Route::get('/students/delete/{id}', [StudentController::class, 'delete']);

    // Teacher Routes
    Route::get('/teachers', [TeacherController::class, 'index']);
    Route::get('/teachers/create', [TeacherController::class, 'create']);
    Route::post('/teachers/store', [TeacherController::class, 'store']);
    Route::get('/teachers/edit/{id}', [TeacherController::class, 'edit']);
    Route::post('/teachers/update/{id}', [TeacherController::class, 'update']);
    Route::get('/teachers/delete/{id}', [TeacherController::class, 'delete']);


    // Class Routes
    Route::get('/classes', [ClassController::class, 'index']);
    Route::get('/classes/create', [ClassController::class, 'create']);
    Route::get('/classes/{id}', [ClassController::class, 'show']);
    Route::post('/classes/store', [ClassController::class, 'store']);
    Route::get('/classes/edit/{id}', [ClassController::class, 'edit']);
    Route::post('/classes/update/{id}', [ClassController::class, 'update']);
    Route::get('/classes/delete/{id}', [ClassController::class, 'delete']);

    // Subject Routes
    Route::get('/subjects', [SubjectController::class, 'index']);
    Route::get('/subjects/create', [SubjectController::class, 'create']);
    Route::post('/subjects/store', [SubjectController::class, 'store']);
    Route::get('/subjects/edit/{id}', [SubjectController::class, 'edit']);
    Route::post('/subjects/update/{id}', [SubjectController::class, 'update']);
    Route::get('/subjects/delete/{id}', [SubjectController::class, 'delete']);
    Route::get('/subjects/{id}/teachers', [SubjectController::class, 'teachers']);

    //Schedule Routes
    Route::get('/schedules', [ScheduleController::class, 'index']);
    Route::get('/schedules/create', [ScheduleController::class, 'create']);
    Route::post('/schedules/store', [ScheduleController::class, 'store']);
    Route::get('/schedules/edit/{id}', [ScheduleController::class, 'edit']);
    Route::post('/schedules/update/{id}', [ScheduleController::class, 'update']);
    Route::get('/schedules/delete/{id}', [ScheduleController::class, 'delete']);

    //Score Routes
    Route::get('/scores', [ScoreController::class, 'index']);
    Route::get('/scores/create', [ScoreController::class, 'create']);
    Route::post('/scores/store', [ScoreController::class, 'store']);
    Route::get('/scores/edit/{id}', [ScoreController::class, 'edit']);
    Route::post('/scores/update/{id}', [ScoreController::class, 'update']);
    Route::get('/scores/delete/{id}', [ScoreController::class, 'delete']);

    //Parent Routes
    Route::get('/parents', [ParentModelController::class, 'index']);
    Route::get('/parents/create', [ParentModelController::class, 'create']);
    Route::post('/parents/store', [ParentModelController::class, 'store']);
    Route::get('/parents/edit/{id}', [ParentModelController::class, 'edit']);
    Route::post('/parents/update/{id}', [ParentModelController::class, 'update']);
    Route::get('/parents/delete/{id}', [ParentModelController::class, 'delete']);
});


Route::middleware(['auth', 'permission:attendance.view'])->group(function () {
    Route::get('/attendances', [AttendanceController::class, 'index']);
    Route::get('/attendances/edit/{id}', [AttendanceController::class, 'edit']);
    Route::post('/attendances/update/{id}', [AttendanceController::class, 'update']);
    Route::get('/attendances/delete/{id}', [AttendanceController::class, 'delete']);
});

Route::middleware(['auth', 'role:teacher'])->group(function () {
    Route::get('/attendances/create', [AttendanceController::class, 'create']);
    Route::post('/attendances/store', [AttendanceController::class, 'store']);
    Route::get('/my-schedule', [TeacherController::class, 'mySchedule']);
    Route::get('/scores/create', [ScoreController::class, 'create']);
    Route::post('/scores/store', [ScoreController::class, 'store']);
});

require __DIR__.'/auth.php';
