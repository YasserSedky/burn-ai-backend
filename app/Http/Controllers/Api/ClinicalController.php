<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\BurnScan;
use App\Models\Consultation;
use App\Models\FirstAidGuide;
use App\Models\Hospital;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClinicalController extends Controller
{
    private function ensureClinical(Request $request): ?JsonResponse
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            return response()->json(['message' => 'غير مصرح بالوصول إلى البوابة السريرية.'], 403);
        }

        return null;
    }

    public function overview(Request $request): JsonResponse
    {
        if ($deny = $this->ensureClinical($request)) {
            return $deny;
        }

        $stats = [
            'total_patients' => User::where('role', 'patient')->where('is_guest', false)->count(),
            'guest_emergencies' => User::where('is_guest', true)->count(),
            'total_doctors' => User::where('role', 'doctor')->count(),
            'total_scans' => BurnScan::count(),
            'critical_scans' => BurnScan::where('is_critical', true)->count(),
            'pending_consultations' => Consultation::where('status', 'pending')->count(),
            'total_hospitals' => Hospital::where('is_active', true)->count(),
            'published_guides' => FirstAidGuide::where('is_published', true)->count(),
            'avg_healing' => (int) round((float) (BurnScan::avg('healing_progress') ?? 0)),
        ];

        $recentScans = BurnScan::with(['user:id,name,phone,medical_file_number,blood_type,has_diabetes_or_allergy', 'reviewer:id,name'])
            ->latest()
            ->limit(8)
            ->get();

        $pendingConsultations = Consultation::with([
            'user:id,name,phone,medical_file_number',
            'hospital:id,name',
            'burnScan:id,case_title,burn_degree_label,healing_progress',
        ])
            ->where('status', 'pending')
            ->latest()
            ->limit(6)
            ->get();

        return response()->json([
            'stats' => $stats,
            'recent_scans' => $recentScans,
            'pending_consultations' => $pendingConsultations,
        ]);
    }

    public function patients(Request $request): JsonResponse
    {
        if ($deny = $this->ensureClinical($request)) {
            return $deny;
        }

        $query = User::where('role', 'patient')
            ->withCount(['burnScans', 'consultations'])
            ->with(['burnScans' => fn ($q) => $q->with('reviewer:id,name')->latest()->limit(5)]);

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('medical_file_number', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        $patients = $query->latest()->get()->map(function (User $u) {
            $latestScan = $u->burnScans->first();

            return [
                'id' => $u->id,
                'name' => $u->name,
                'phone' => str_starts_with((string) $u->phone, 'guest_') ? 'طوارئ' : $u->phone,
                'email' => $u->email,
                'city' => $u->city,
                'blood_type' => $u->blood_type,
                'medical_file_number' => $u->medical_file_number,
                'has_diabetes_or_allergy' => $u->has_diabetes_or_allergy,
                'medical_notes' => $u->medical_notes,
                'is_guest' => $u->is_guest,
                'is_active' => $u->is_active,
                'burn_scans_count' => $u->burn_scans_count,
                'consultations_count' => $u->consultations_count,
                'latest_scan' => $latestScan,
                'scans' => $u->burnScans,
            ];
        });

        return response()->json(['patients' => $patients]);
    }

    public function scans(Request $request): JsonResponse
    {
        if ($deny = $this->ensureClinical($request)) {
            return $deny;
        }

        $query = BurnScan::with([
            'user:id,name,phone,medical_file_number,blood_type,city,has_diabetes_or_allergy',
            'reviewer:id,name',
        ]);

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }
        if ($degree = $request->query('degree')) {
            $query->where('burn_degree', $degree);
        }
        if ($request->boolean('critical')) {
            $query->where('is_critical', true);
        }
        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('case_title', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%")->orWhere('medical_file_number', 'like', "%{$search}%"));
            });
        }

        return response()->json([
            'scans' => $query->latest()->get(),
        ]);
    }

    public function updateScan(Request $request, BurnScan $burnScan): JsonResponse
    {
        if ($deny = $this->ensureClinical($request)) {
            return $deny;
        }

        $validated = $request->validate([
            'doctor_notes' => ['nullable', 'string', 'max:2000'],
            'healing_progress' => ['required', 'integer', 'min:0', 'max:100'],
            'status' => ['required', 'in:active,under_observation,healed,critical'],
            'burn_degree' => ['sometimes', 'in:pending_ai,first,second_superficial,second_deep,third'],
            'burn_degree_label' => ['sometimes', 'string', 'max:120'],
            'infection_signs' => ['sometimes', 'boolean'],
            'is_critical' => ['sometimes', 'boolean'],
        ]);

        $burnScan->update([
            'doctor_notes' => $validated['doctor_notes'] ?? $burnScan->doctor_notes,
            'healing_progress' => $validated['healing_progress'],
            'status' => $validated['status'],
            'burn_degree' => $validated['burn_degree'] ?? $burnScan->burn_degree,
            'burn_degree_label' => $validated['burn_degree_label'] ?? $burnScan->burn_degree_label,
            'infection_signs' => $validated['infection_signs'] ?? $burnScan->infection_signs,
            'is_critical' => $validated['is_critical'] ?? $burnScan->is_critical,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        AppNotification::create([
            'user_id' => $burnScan->user_id,
            'title' => 'توصية جديدة من الطبيب الاستشاري',
            'body' => "أضاف {$request->user()->name} توصيات طبية على ({$burnScan->case_title}) — نسبة التعافي {$burnScan->healing_progress}%.",
            'type' => 'analysis',
            'data' => ['burn_scan_id' => $burnScan->id],
        ]);

        return response()->json([
            'message' => 'تم حفظ توصيات الطبيب وتحديث حالة المريض بنجاح.',
            'scan' => $burnScan->fresh()->load(['user:id,name,phone,medical_file_number,blood_type,city,has_diabetes_or_allergy', 'reviewer:id,name']),
        ]);
    }

    public function consultations(Request $request): JsonResponse
    {
        if ($deny = $this->ensureClinical($request)) {
            return $deny;
        }

        $query = Consultation::with([
            'user:id,name,phone,medical_file_number',
            'hospital:id,name,governorate',
            'burnScan:id,case_title,burn_degree_label,healing_progress',
            'responder:id,name',
        ]);

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return response()->json([
            'consultations' => $query->latest()->get(),
        ]);
    }

    public function replyConsultation(Request $request, Consultation $consultation): JsonResponse
    {
        if ($deny = $this->ensureClinical($request)) {
            return $deny;
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,reviewed,scheduled,closed'],
            'admin_reply' => ['required', 'string', 'max:2000'],
        ], [
            'admin_reply.required' => 'يرجى كتابة التوجيه أو الرد الطبي.',
        ]);

        $consultation->update([
            'status' => $validated['status'],
            'admin_reply' => $validated['admin_reply'],
            'responded_by' => $request->user()->id,
            'responded_at' => now(),
        ]);

        AppNotification::create([
            'user_id' => $consultation->user_id,
            'title' => 'رد الطبيب الاستشاري على طلبك',
            'body' => $validated['admin_reply'],
            'type' => 'consultation',
            'data' => ['consultation_id' => $consultation->id],
        ]);

        return response()->json([
            'message' => 'تم إرسال الرد الطبي وإشعار المريض بنجاح.',
            'consultation' => $consultation->fresh()->load([
                'user:id,name,phone,medical_file_number',
                'hospital:id,name,governorate',
                'burnScan:id,case_title,burn_degree_label,healing_progress',
                'responder:id,name',
            ]),
        ]);
    }
}
