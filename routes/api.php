<?php

use App\Http\Controllers\Api\AdminManagementController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BurnScanController;
use App\Http\Controllers\Api\CareReminderController;
use App\Http\Controllers\Api\ClinicalController;
use App\Http\Controllers\Api\ConsultationController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\EmergencyContactController;
use App\Http\Controllers\Api\FirstAidGuideController;
use App\Http\Controllers\Api\HospitalController;
use App\Http\Controllers\Api\NotificationController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Health check
    Route::get('/health', fn () => response()->json([
        'status' => 'ok',
        'service' => 'Burn AI Clinical API',
        'version' => '1.0.0',
        'timestamp' => now()->toIso8601String(),
    ]));

    // Public Auth Routes
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/guest-emergency', [AuthController::class, 'guestEmergency']);
        Route::post('/forgot-password/send-otp', [AuthController::class, 'sendOtp']);
        Route::post('/forgot-password/verify-reset', [AuthController::class, 'verifyAndResetPassword']);
    });

    // Public Reference Resources (First Aid Guides & Accredited Hospitals)
    Route::get('/first-aid-guides', [FirstAidGuideController::class, 'index']);
    Route::get('/first-aid-guides/{idOrSlug}', [FirstAidGuideController::class, 'show']);
    Route::get('/hospitals', [HospitalController::class, 'index']);

    // Authenticated Patient / Doctor / Admin API Routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::put('/auth/me', [AuthController::class, 'updateProfile']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        Route::get('/dashboard', [DashboardController::class, 'index']);

        Route::get('/scans', [BurnScanController::class, 'index']);
        Route::post('/scans', [BurnScanController::class, 'store']);
        Route::get('/scans/{burnScan}', [BurnScanController::class, 'show']);
        Route::patch('/scans/{burnScan}', [BurnScanController::class, 'update']);
        Route::get('/scans/{burnScan}/report', [BurnScanController::class, 'report']);

        Route::get('/reminders', [CareReminderController::class, 'index']);
        Route::post('/reminders', [CareReminderController::class, 'store']);
        Route::patch('/reminders/{careReminder}', [CareReminderController::class, 'update']);
        Route::post('/reminders/{careReminder}/complete', [CareReminderController::class, 'complete']);
        Route::delete('/reminders/{careReminder}', [CareReminderController::class, 'destroy']);

        Route::get('/emergency-contacts', [EmergencyContactController::class, 'index']);
        Route::post('/emergency-contacts', [EmergencyContactController::class, 'store']);
        Route::delete('/emergency-contacts/{emergencyContact}', [EmergencyContactController::class, 'destroy']);

        Route::get('/consultations', [ConsultationController::class, 'index']);
        Route::post('/consultations', [ConsultationController::class, 'store']);

        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::post('/notifications/{appNotification}/read', [NotificationController::class, 'markRead']);
        Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead']);

        // Doctor & Admin Clinical Portal Routes
        Route::prefix('clinical')->group(function () {
            Route::get('/overview', [ClinicalController::class, 'overview']);
            Route::get('/patients', [ClinicalController::class, 'patients']);
            Route::get('/scans', [ClinicalController::class, 'scans']);
            Route::patch('/scans/{burnScan}', [ClinicalController::class, 'updateScan']);
            Route::get('/consultations', [ClinicalController::class, 'consultations']);
            Route::patch('/consultations/{consultation}/reply', [ClinicalController::class, 'replyConsultation']);
        });

        // Admin-Only Management Routes
        Route::prefix('admin')->group(function () {
            Route::get('/users', [AdminManagementController::class, 'users']);
            Route::post('/users', [AdminManagementController::class, 'createUser']);
            Route::patch('/users/{user}/toggle', [AdminManagementController::class, 'toggleUser']);
            Route::patch('/users/{user}/role', [AdminManagementController::class, 'updateUserRole']);

            Route::get('/guides', [AdminManagementController::class, 'guides']);
            Route::post('/guides', [AdminManagementController::class, 'storeGuide']);
            Route::delete('/guides/{firstAidGuide}', [AdminManagementController::class, 'destroyGuide']);

            Route::post('/hospitals', [AdminManagementController::class, 'storeHospital']);
            Route::delete('/hospitals/{hospital}', [AdminManagementController::class, 'destroyHospital']);

            Route::post('/notifications', [AdminManagementController::class, 'sendNotification']);
        });
    });
});
