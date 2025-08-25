<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\BusinessController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Middleware\Authenticate;

Route::middleware('web')->group(function () {
    Route::get('/login', [UserController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [UserController::class, 'login'])->name('userlogin');

    Route::middleware([Authenticate::class])->group(function () {

        Route::get('/index', [UserController::class, 'index'])->name('index');
        Route::get('/employes', fn() => view('employes'))->name('employes');
        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance');
        Route::get('/business', [BusinessController::class, 'index'])->name('business');
        Route::get('/report', fn() => view('report'))->name('report');
        Route::get('/setting', fn() => view('setting'))->name('setting');
        Route::post('/logout', [UserController::class, 'logout'])->name('logout');
        Route::get('/notification', fn() => view('notification'))->name('notification');
        Route::get('/leavepage', [BusinessController::class, 'leaveList'])->name('leavepage');
        Route::get('/workdetail', fn() => view('workdetail'))->name('workdetail');
        Route::get('/livebussiness', fn() => view('livebussiness'))->name('livebussiness');

        Route::get('/search-users', [UserController::class, 'searchUsers'])->name('search');

    });
});