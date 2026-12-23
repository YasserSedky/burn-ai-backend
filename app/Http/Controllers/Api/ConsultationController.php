<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Consultation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $consultations = $request->user()
            ->consultations()
            ->with(['hospital:id,name,governorate,hotline,phone', 'burnScan:id,case_title,burn_degree_label'])
            ->latest()
            ->get();

        return response()->json([
            'consultations' => $consultations,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'burn_scan_id' => ['nullable', 'exists:burn_scans,id'],
            'hospital_id' => ['nullable', 'exists:hospitals,id'],
            'patient_notes' => ['nullable', 'string', 'max:1000'],
            'urgency' => ['nullable', 'in:normal,urgent,critical'],
        ]);

        $consultation = Consultation::create([
            'user_id' => $request->user()->id,
            'burn_scan_id' => $validated['burn_scan_id'] ?? null,
            'hospital_id' => $validated['hospital_id'] ?? null,
            'patient_notes' => $validated['patient_notes'] ?? 'طلب مراجعة طبية لحالة حرق.',
            'urgency' => $validated['urgency'] ?? 'normal',
            'status' => 'pending',
        ]);

        AppNotification::create([
            'user_id' => $request->user()->id,
            'title' => 'تم إرسال طلب الاستشارة الطبية',
            'body' => 'سيقوم الفريق الطبي بمراجعة حالتك والرد عليك في أقرب وقت.',
            'type' => 'consultation',
            'data' => ['consultation_id' => $consultation->id],
        ]);

        return response()->json([
            'message' => 'تم إرسال طلب الاستشارة للطبيب والمركز المختص بنجاح.',
            'consultation' => $consultation->load(['hospital:id,name,governorate,hotline,phone', 'burnScan:id,case_title,burn_degree_label']),
        ], 201);
    }
}
