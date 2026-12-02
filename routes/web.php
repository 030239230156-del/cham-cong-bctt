<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Middleware\ForcePasswordChange;


Route::get('/', fn() => redirect('/cham-cong'));

Route::middleware('guest')->group(function () {
    Route::get('/dang-nhap', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/dang-nhap', [AuthController::class, 'login'])
        ->middleware('throttle:10,1') // tối đa 10 lần/phút, chống dò mật khẩu
        ->name('login.attempt');
});

Route::middleware(['auth', ForcePasswordChange::class])->group(function () {
    Route::get('/cham-cong', fn() => view('attendance.index'));
    Route::get('/lich-cua-toi', fn() => view('schedule.index'));

    Route::get('/toi', [ProfileController::class, 'show'])->name('profile');
    Route::post('/toi', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/toi/mat-khau', [ProfileController::class, 'password'])->name('profile.password');
    Route::post('/dang-xuat', [ProfileController::class, 'logout'])->name('logout');

    // Quyền admin được kiểm tra bên trong AdminController
    Route::prefix('admin/tai-khoan')
        ->name('admin.')
        ->controller(AdminController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/them', 'form')->name('create');
            Route::post('/', 'save')->name('store');
            Route::get('/{user}/sua', 'form')->name('edit');
            Route::put('/{user}', 'save')->name('update');
        });
    Route::prefix('cham-cong')->controller(AttendanceController::class)->group(function () {
        Route::get('/du-lieu', 'data');
        Route::post('/check-in', 'checkIn');
        Route::post('/check-out', 'checkOut');
        Route::post('/dang-ky-ca', 'register');
        Route::post('/bo-sung', 'adjust');
    });

    // Manager / Admin (quyền được kiểm tra bên trong controller)
    Route::prefix('quan-ly')->controller(AttendanceController::class)->group(function () {
        Route::get('/', 'managerPage');
        Route::get('/hom-nay', 'teamToday');
        Route::get('/yeu-cau', 'teamRequests');
        Route::post('/yeu-cau/{id}', 'review');
        Route::get('/bang-cong', 'report');
        Route::get('/lich/{user}', 'teamCalendar');
    });
});
