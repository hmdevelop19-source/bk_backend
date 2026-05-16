<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\CounselingSessionController;
use App\Http\Controllers\CaseRecordController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SettingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('students', StudentController::class);
Route::apiResource('sessions', CounselingSessionController::class);
Route::apiResource('records', CaseRecordController::class);
Route::apiResource('schedules', ScheduleController::class);

Route::get('settings', [SettingController::class, 'index']);
Route::post('settings', [SettingController::class, 'store']);
