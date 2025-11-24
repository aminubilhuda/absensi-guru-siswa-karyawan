<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('welcome');
    });
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Kiosk Mode (Public)
    Route::get('/kiosk', [AttendanceController::class, 'kiosk'])->name('kiosk');
    Route::get('/kiosk/data', [AttendanceController::class, 'kioskData'])->name('kiosk.data');
    Route::post('/kiosk/check-in', [AttendanceController::class, 'kioskCheckIn'])->name('kiosk.check-in');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [App\Http\Controllers\ProfileController::class, 'edit'])->name('edit');
        Route::post('/', [App\Http\Controllers\ProfileController::class, 'update'])->name('update');
    });
    
    // Attendance
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        Route::get('/check-in', [AttendanceController::class, 'showCheckIn'])->name('check-in');
        Route::post('/check-in', [AttendanceController::class, 'checkIn'])->name('check-in.submit');
        Route::get('/check-out', [AttendanceController::class, 'showCheckOut'])->name('check-out');
        Route::post('/check-out', [AttendanceController::class, 'checkOut'])->name('check-out.submit');
        Route::post('/validate-location', [AttendanceController::class, 'validateLocation'])->name('validate-location');
    });
    
    // Leave Requests
    Route::prefix('leave-requests')->name('leave-requests.')->group(function () {
        Route::get('/', [LeaveRequestController::class, 'index'])->name('index');
        Route::get('/create', [LeaveRequestController::class, 'create'])->name('create');
        Route::post('/', [LeaveRequestController::class, 'store'])->name('store');
        
        // Approval routes (admin & guru only)
        Route::middleware('role:admin,guru')->group(function () {
            Route::post('/{id}/approve', [LeaveRequestController::class, 'approve'])->name('approve');
            Route::post('/{id}/reject', [LeaveRequestController::class, 'reject'])->name('reject');
        });
    });
    
    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        // User Management
        Route::resource('users', UserController::class);
        Route::post('users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        
        // Location Management
        Route::resource('locations', LocationController::class);
        
        // QR Code Management
        Route::prefix('qr-codes')->name('qr-codes.')->group(function () {
            Route::get('/', [QrCodeController::class, 'show'])->name('show');
            Route::post('/generate', [QrCodeController::class, 'generate'])->name('generate');
            Route::post('/{id}/refresh', [QrCodeController::class, 'refresh'])->name('refresh');
        });
        
        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/export', [ReportController::class, 'export'])->name('export');
        });
        
        // Settings
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [SettingController::class, 'index'])->name('index');
            Route::post('/', [SettingController::class, 'update'])->name('update');
        });
    });
    
    // Reports for Guru
    Route::prefix('reports')->name('reports.')->middleware('role:admin,guru')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/export', [ReportController::class, 'export'])->name('export');
    });
});
