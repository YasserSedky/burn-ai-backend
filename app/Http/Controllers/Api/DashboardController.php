<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FirstAidGuide;
use App\Models\Hospital;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private readonly AuthController $authController) {}

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $latestScan = $user->burnScans()->with('reviewer:id,name')->latest()->first();
        $nextReminder = $user->careReminders()
            ->where('is_active', true)
            ->orderBy('next_due_at')
            ->first();

        $unreadNotifications = $user->appNotifications()
            ->where('is_read', false)
            ->count();

        $guides = FirstAidGuide::where('is_published', true)
            ->orderBy('sort_order')
            ->limit(4)
            ->get();

        $hospitals = Hospital::where('is_active', true)
            ->orderByDesc('has_tissue_bank')
            ->limit(5)
            ->get();

        return response()->json([
            'user' => $this->authController->formatUser($user),
            'stats' => $this->authController->computeStats($user),
            'unread_notifications_count' => $unreadNotifications,
            'next_reminder' => $nextReminder,
            'latest_scan' => $latestScan,
            'featured_guides' => $guides,
            'featured_hospitals' => $hospitals,
        ]);
    }
}
