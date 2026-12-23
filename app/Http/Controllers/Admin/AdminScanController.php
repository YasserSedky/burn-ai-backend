<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\BurnScan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminScanController extends Controller
{
    public function index(Request $request): View
    {
        $query = BurnScan::with(['user:id,name,phone,medical_file_number', 'reviewer:id,name']);

        if ($degree = $request->query('degree')) {
            $query->where('burn_degree', $degree);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($request->boolean('critical')) {
            $query->where('is_critical', true);
        }

        $scans = $query->latest()->paginate(15)->withQueryString();

        return view('admin.scans.index', compact('scans'));
    }

    public function show(BurnScan $burnScan): View
    {
        $burnScan->load(['user', 'reviewer:id,name', 'consultations.hospital']);

        return view('admin.scans.show', ['scan' => $burnScan]);
    }

    public function update(Request $request, BurnScan $burnScan): RedirectResponse
    {
        $validated = $request->validate([
            'burn_degree' => ['required', 'in:pending_ai,first,second_superficial,second_deep,third'],
            'burn_degree_label' => ['required', 'string', 'max:120'],
            'status' => ['required', 'in:active,under_observation,healed,critical'],
            'healing_progress' => ['required', 'integer', 'min:0', 'max:100'],
            'infection_signs' => ['sometimes', 'boolean'],
            'is_critical' => ['sometimes', 'boolean'],
            'doctor_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $burnScan->update([
            'burn_degree' => $validated['burn_degree'],
            'burn_degree_label' => $validated['burn_degree_label'],
            'status' => $validated['status'],
            'healing_progress' => $validated['healing_progress'],
            'infection_signs' => $request->boolean('infection_signs'),
            'is_critical' => $request->boolean('is_critical'),
            'doctor_notes' => $validated['doctor_notes'],
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        AppNotification::create([
            'user_id' => $burnScan->user_id,
            'title' => 'تحديث طبي على فحص الحرق',
            'body' => "قام الطبيب بمراجعة تقرير ({$burnScan->case_title}) وتحديث نسبة التعافي إلى {$burnScan->healing_progress}%.",
            'type' => 'analysis',
            'data' => ['burn_scan_id' => $burnScan->id],
        ]);

        return back()->with('success', 'تم حفظ المراجعة الطبية وإشعار المريض بنجاح.');
    }
}
