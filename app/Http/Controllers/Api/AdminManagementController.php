<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\FirstAidGuide;
use App\Models\Hospital;
use App\Models\User;
use App\Services\UserOnboardingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminManagementController extends Controller
{
    public function __construct(private readonly UserOnboardingService $onboarding) {}

    private function ensureAdmin(Request $request): ?JsonResponse
    {
        if (! $request->user() || $request->user()->role !== 'admin') {
            return response()->json(['message' => 'هذه الصلاحية متاحة لمدير النظام فقط.'], 403);
        }

        return null;
    }

    public function users(Request $request): JsonResponse
    {
        if ($deny = $this->ensureAdmin($request)) {
            return $deny;
        }

        $query = User::withCount(['burnScans', 'consultations']);
        if ($role = $request->query('role')) {
            $query->where('role', $role);
        }
        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('medical_file_number', 'like', "%{$search}%");
            });
        }

        return response()->json([
            'users' => $query->latest()->get(),
        ]);
    }

    public function createUser(Request $request): JsonResponse
    {
        if ($deny = $this->ensureAdmin($request)) {
            return $deny;
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:patient,doctor,admin'],
            'city' => ['nullable', 'string', 'max:100'],
            'blood_type' => ['nullable', 'string', 'max:10'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?: null,
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'city' => $validated['city'] ?? 'القاهرة، مصر',
            'blood_type' => $validated['blood_type'] ?? 'O+',
            'is_active' => true,
            'is_verified' => true,
        ]);

        $this->onboarding->provisionDefaults($user);

        return response()->json([
            'message' => "تم إنشاء حساب {$user->name} بنجاح.",
            'user' => $user->fresh()->loadCount(['burnScans', 'consultations']),
        ], 201);
    }

    public function toggleUser(Request $request, User $user): JsonResponse
    {
        if ($deny = $this->ensureAdmin($request)) {
            return $deny;
        }

        if ($user->id === $request->user()->id) {
            return response()->json(['message' => 'لا يمكنك إيقاف حسابك الحالي.'], 422);
        }

        $user->update(['is_active' => ! $user->is_active]);

        return response()->json([
            'message' => 'تم تحديث حالة الحساب.',
            'user' => $user->fresh(),
        ]);
    }

    public function updateUserRole(Request $request, User $user): JsonResponse
    {
        if ($deny = $this->ensureAdmin($request)) {
            return $deny;
        }

        $validated = $request->validate([
            'role' => ['required', 'in:patient,doctor,admin'],
        ]);

        if ($user->id === $request->user()->id && $validated['role'] !== 'admin') {
            return response()->json(['message' => 'لا يمكنك خفض صلاحيات حسابك الحالي.'], 422);
        }

        $user->update(['role' => $validated['role']]);

        return response()->json([
            'message' => 'تم تحديث الصلاحية بنجاح.',
            'user' => $user->fresh(),
        ]);
    }

    public function guides(Request $request): JsonResponse
    {
        if ($deny = $this->ensureAdmin($request)) {
            return $deny;
        }

        return response()->json([
            'guides' => FirstAidGuide::orderBy('sort_order')->get(),
        ]);
    }

    public function storeGuide(Request $request): JsonResponse
    {
        if ($deny = $this->ensureAdmin($request)) {
            return $deny;
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'burn_type' => ['required', 'string', 'max:60'],
            'short_description' => ['required', 'string', 'max:500'],
            'steps' => ['required', 'array', 'min:1'],
            'do_not_list' => ['nullable', 'array'],
            'emergency_threshold' => ['nullable', 'string', 'max:500'],
            'color_hex' => ['nullable', 'string', 'max:15'],
        ]);

        $guide = FirstAidGuide::create([
            'slug' => Str::slug($validated['title'].'-'.Str::random(4)),
            'title' => $validated['title'],
            'burn_type' => $validated['burn_type'],
            'short_description' => $validated['short_description'],
            'icon_name' => 'medical_services',
            'color_hex' => $validated['color_hex'] ?? '#005F6A',
            'steps' => $validated['steps'],
            'do_not_list' => $validated['do_not_list'] ?? [],
            'emergency_threshold' => $validated['emergency_threshold'] ?? null,
            'is_published' => true,
            'sort_order' => (FirstAidGuide::max('sort_order') ?? 0) + 1,
        ]);

        return response()->json([
            'message' => 'تم إضافة دليل الإسعافات بنجاح.',
            'guide' => $guide,
        ], 201);
    }

    public function destroyGuide(Request $request, FirstAidGuide $firstAidGuide): JsonResponse
    {
        if ($deny = $this->ensureAdmin($request)) {
            return $deny;
        }

        $firstAidGuide->delete();

        return response()->json(['message' => 'تم حذف الدليل.']);
    }

    public function storeHospital(Request $request): JsonResponse
    {
        if ($deny = $this->ensureAdmin($request)) {
            return $deny;
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'governorate' => ['required', 'string', 'max:60'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'hotline' => ['nullable', 'string', 'max:20'],
            'type' => ['required', 'in:specialized_burn_center,university_hospital,general_er'],
            'has_tissue_bank' => ['sometimes', 'boolean'],
            'is_24_7' => ['sometimes', 'boolean'],
        ]);

        $hospital = Hospital::create([
            ...$validated,
            'has_tissue_bank' => (bool) ($validated['has_tissue_bank'] ?? false),
            'is_24_7' => (bool) ($validated['is_24_7'] ?? true),
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'تم إضافة المستشفى بنجاح.',
            'hospital' => $hospital,
        ], 201);
    }

    public function destroyHospital(Request $request, Hospital $hospital): JsonResponse
    {
        if ($deny = $this->ensureAdmin($request)) {
            return $deny;
        }

        $hospital->delete();

        return response()->json(['message' => 'تم حذف المستشفى.']);
    }

    public function sendNotification(Request $request): JsonResponse
    {
        if ($deny = $this->ensureAdmin($request)) {
            return $deny;
        }

        $validated = $request->validate([
            'target' => ['required', 'string'], // 'all' or user_id
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:1000'],
            'type' => ['required', 'in:system,reminder,emergency,consultation'],
        ]);

        if ($validated['target'] === 'all') {
            $users = User::where('role', 'patient')->where('is_active', true)->get(['id']);
            foreach ($users as $u) {
                AppNotification::create([
                    'user_id' => $u->id,
                    'title' => $validated['title'],
                    'body' => $validated['body'],
                    'type' => $validated['type'],
                ]);
            }

            return response()->json([
                'message' => "تم إرسال التنبيه إلى جميع المرضى ({$users->count()}).",
            ], 201);
        }

        $patient = User::findOrFail($validated['target']);
        AppNotification::create([
            'user_id' => $patient->id,
            'title' => $validated['title'],
            'body' => $validated['body'],
            'type' => $validated['type'],
        ]);

        return response()->json([
            'message' => "تم إرسال التنبيه إلى {$patient->name} بنجاح.",
        ], 201);
    }
}
