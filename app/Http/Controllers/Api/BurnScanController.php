<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\BurnScan;
use App\Models\User;
use App\Services\BurnAnalysisService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BurnScanController extends Controller
{
    public function __construct(private readonly BurnAnalysisService $analyzer) {}

    public function index(Request $request): JsonResponse
    {
        $scans = $request->user()
            ->burnScans()
            ->with('reviewer:id,name')
            ->latest()
            ->get();

        return response()->json([
            'scans' => $scans,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'burn_cause' => ['required', 'string', 'max:60'],
            'body_location' => ['required', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'max:8192'],
        ], [
            'burn_cause.required' => 'يرجى تحديد سبب الحرق.',
            'body_location.required' => 'يرجى تحديد موقع الإصابة.',
            'image.image' => 'الملف المرفوع يجب أن يكون صورة صالحة.',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 8 ميجابايت.',
        ]);

        /** @var User $user */
        $user = $request->user();

        $uploadedFile = $request->file('image');
        $imagePath = null;

        if ($uploadedFile) {
            // Store the raw image untouched without any compression or pixel processing.
            $imagePath = $uploadedFile->store('scans', 'public');
        }

        $analysis = $this->analyzer->analyze(
            $uploadedFile,
            $validated['burn_cause'],
            $validated['body_location'],
            $user
        );

        $scan = BurnScan::create([
            'user_id' => $user->id,
            'image_path' => $imagePath,
            'doctor_notes' => $validated['notes'] ?? null,
            ...$analysis,
        ]);

        AppNotification::create([
            'user_id' => $user->id,
            'title' => $scan->burn_degree === 'pending_ai'
                ? 'تم حفظ صورة الفحص بنجاح'
                : ($scan->is_critical ? 'تنبيه طبي عاجل: تقييم حرق حرج' : 'اكتمال التحليل الذكي للحرق'),
            'body' => $scan->burn_degree === 'pending_ai'
                ? "{$scan->case_title}: تم حفظ الصورة بدون معالجة وهي جاهزة لمودل الذكاء الاصطناعي أو مراجعة الطبيب."
                : "{$scan->case_title}: {$scan->burn_degree_label} (المساحة المقدرة {$scan->tbsa_percentage}%).",
            'type' => $scan->is_critical ? 'emergency' : 'analysis',
            'data' => ['burn_scan_id' => $scan->id],
        ]);

        return response()->json([
            'message' => $scan->burn_degree === 'pending_ai'
                ? 'تم التقاط الصورة وحفظها بنجاح بدون معالجة مسبقة.'
                : 'تم تحليل الصورة وإصدار التقرير السريري بنجاح.',
            'scan' => $scan->fresh(),
        ], 201);
    }

    public function show(Request $request, BurnScan $burnScan): JsonResponse
    {
        if ($burnScan->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            return response()->json(['message' => 'غير مصرح بعرض هذا التقرير.'], 403);
        }

        return response()->json([
            'scan' => $burnScan->load('reviewer:id,name'),
        ]);
    }

    public function update(Request $request, BurnScan $burnScan): JsonResponse
    {
        if ($burnScan->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            return response()->json(['message' => 'غير مصرح بتحديث هذا الفحص.'], 403);
        }

        $validated = $request->validate([
            'healing_progress' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'status' => ['sometimes', 'in:active,under_observation,healed,critical'],
            'infection_signs' => ['sometimes', 'boolean'],
        ]);

        $burnScan->update($validated);

        return response()->json([
            'message' => 'تم تحديث حالة التعافي بنجاح.',
            'scan' => $burnScan->fresh(),
        ]);
    }

    public function report(Request $request, BurnScan $burnScan): JsonResponse
    {
        if ($burnScan->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            return response()->json(['message' => 'غير مصرح.'], 403);
        }

        $burnScan->load('user:id,name,medical_file_number,blood_type,city,has_diabetes_or_allergy', 'reviewer:id,name');

        return response()->json([
            'report' => [
                'report_code' => 'RPT-'.str_pad((string) $burnScan->id, 5, '0', STR_PAD_LEFT),
                'generated_at' => now()->toIso8601String(),
                'printable_url' => url("/reports/scans/{$burnScan->id}"),
                'scan' => $burnScan,
            ],
        ]);
    }
}
