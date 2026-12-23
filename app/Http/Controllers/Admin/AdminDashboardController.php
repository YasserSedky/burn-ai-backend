<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BurnScan;
use App\Models\Consultation;
use App\Models\FirstAidGuide;
use App\Models\Hospital;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_patients' => User::where('role', 'patient')->where('is_guest', false)->count(),
            'guest_emergencies' => User::where('is_guest', true)->count(),
            'total_scans' => BurnScan::count(),
            'critical_scans' => BurnScan::where('is_critical', true)->count(),
            'pending_consultations' => Consultation::where('status', 'pending')->count(),
            'total_hospitals' => Hospital::where('is_active', true)->count(),
            'published_guides' => FirstAidGuide::where('is_published', true)->count(),
            'avg_healing' => (int) round((float) (BurnScan::avg('healing_progress') ?? 0)),
        ];

        $degreeCounts = [
            'first' => BurnScan::where('burn_degree', 'first')->count(),
            'second_superficial' => BurnScan::where('burn_degree', 'second_superficial')->count(),
            'second_deep' => BurnScan::where('burn_degree', 'second_deep')->count(),
            'third' => BurnScan::where('burn_degree', 'third')->count(),
        ];

        $dailyLabels = [];
        $dailyCounts = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dailyLabels[] = $date->format('m/d');
            $dailyCounts[] = BurnScan::whereDate('created_at', $date->toDateString())->count();
        }

        $recentScans = BurnScan::with('user:id,name,phone,medical_file_number')
            ->latest()
            ->limit(6)
            ->get();

        $pendingConsultations = Consultation::with(['user:id,name,phone', 'hospital:id,name', 'burnScan:id,case_title,burn_degree_label'])
            ->where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'degreeCounts',
            'dailyLabels',
            'dailyCounts',
            'recentScans',
            'pendingConsultations'
        ));
    }
}
