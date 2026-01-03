<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\ClassRoomController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\ExamController;
use App\Http\Controllers\Api\GradeController;
use App\Http\Controllers\Api\SubjectController;

/*
|--------------------------------------------------------------------------
| Public Auth Routes (بدون توكن)
|--------------------------------------------------------------------------
*/
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Protected Routes (Sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Authenticated User
    |--------------------------------------------------------------------------
    */
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('user', [AuthController::class, 'user']);

    /*
    |--------------------------------------------------------------------------
    | Admin & Teacher Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin|teacher')->group(function () {

        // الصفوف
        Route::apiResource('class-rooms', ClassRoomController::class);

        // الطلاب
        Route::apiResource('students', StudentController::class);

        // المواد
        Route::apiResource('subjects', SubjectController::class);

        // الامتحانات
        Route::apiResource('exams', ExamController::class);

        // الدرجات
        Route::apiResource('grades', GradeController::class)
            ->only(['index', 'store', 'destroy']);

        // الحضور
        Route::apiResource('attendances', AttendanceController::class)
            ->except(['create', 'edit']);
    });

    /*
    |--------------------------------------------------------------------------
    | Student Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:student')->group(function () {

        // الطالب يشوف حضوره فقط
        Route::get('my-attendances', [AttendanceController::class, 'index']);

        // الطالب يشوف درجاته فقط
        Route::get('my-grades', [GradeController::class, 'index']);
    });

});