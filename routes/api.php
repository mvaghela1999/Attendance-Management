<?php

use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\api\BussinesController;
use App\Http\Controllers\api\WorkReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
      Route::post('/attendance/check', [AttendanceController::class, 'markCheckInOut']);
      Route::get('/attendance/today-status', [AttendanceController::class, 'getTodayStatus']);
      Route::get('/attendance/today-logs', [AttendanceController::class, 'getTodayLogs']);
      Route::get('/attendance/list', [AttendanceController::class, 'attendacelist']);
      Route::get('/bussiness', [BussinesController::class, 'businessMatrix']);
      Route::post('/leaverequest', [BussinesController::class, 'requestLeave']);
      // Route::post('/leave/{id}/updatestatus', [BussinesController::class, 'updateLeaveStatus']);
      Route::get('/leavelist', [BussinesController::class, 'leaveList']);
      Route::post('/workdata', [WorkReportController::class, 'workStore']); // Create
      Route::get('/worklist', [WorkReportController::class, 'worklist']);  // Get list
      Route::post('/goal/set', [BussinesController::class, 'setGoal']);
      Route::get('/goal/get', [BussinesController::class, 'getGoal']);
      Route::get('user/profile', [AuthController::class, 'getProfile']);
      Route::get('homepageapi', [AuthController::class, 'homepageapi']);

});

