<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminConsultationController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminGuideController;
use App\Http\Controllers\Admin\AdminHospitalController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\AdminScanController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('admin.dashboard'));

Route::get('/reports/scans/{burnScan}', [ReportController::class, 'showScanReport'])
    ->name('reports.scan');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/scans', [AdminScanController::class, 'index'])->name('scans.index');
        Route::get('/scans/{burnScan}', [AdminScanController::class, 'show'])->name('scans.show');
        Route::patch('/scans/{burnScan}', [AdminScanController::class, 'update'])->name('scans.update');

        Route::get('/consultations', [AdminConsultationController::class, 'index'])->name('consultations.index');
        Route::patch('/consultations/{consultation}/reply', [AdminConsultationController::class, 'reply'])->name('consultations.reply');

        Route::middleware('strict_admin')->group(function () {
            Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
            Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
            Route::patch('/users/{user}/toggle', [AdminUserController::class, 'toggleStatus'])->name('users.toggle');
            Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');

            Route::get('/guides', [AdminGuideController::class, 'index'])->name('guides.index');
            Route::post('/guides', [AdminGuideController::class, 'store'])->name('guides.store');
            Route::put('/guides/{firstAidGuide}', [AdminGuideController::class, 'update'])->name('guides.update');
            Route::delete('/guides/{firstAidGuide}', [AdminGuideController::class, 'destroy'])->name('guides.destroy');

            Route::get('/hospitals', [AdminHospitalController::class, 'index'])->name('hospitals.index');
            Route::post('/hospitals', [AdminHospitalController::class, 'store'])->name('hospitals.store');
            Route::put('/hospitals/{hospital}', [AdminHospitalController::class, 'update'])->name('hospitals.update');
            Route::delete('/hospitals/{hospital}', [AdminHospitalController::class, 'destroy'])->name('hospitals.destroy');

            Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
            Route::post('/notifications', [AdminNotificationController::class, 'send'])->name('notifications.send');
        });
    });
});
