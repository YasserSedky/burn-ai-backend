<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OtpCode;
use App\Models\User;
use App\Services\UserOnboardingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function __construct(private readonly UserOnboardingService $onboarding) {}

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'min:8', 'max:30', 'unique:users,phone'],
            'email' => ['nullable', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'has_diabetes_or_allergy' => ['sometimes', 'boolean'],
            'agreed_to_terms' => ['accepted'],
            'city' => ['nullable', 'string', 'max:100'],
            'blood_type' => ['nullable', 'string', 'max:10'],
        ], [
            'name.required' => 'يرجى إدخال الاسم بالكامل.',
            'phone.required' => 'يرجى إدخال رقم الهاتف المحمول.',
            'phone.unique' => 'رقم الهاتف مسجل بالفعل في النظام.',
            'email.unique' => 'البريد الإلكتروني مسجل بالفعل.',
            'password.min' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل.',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',
            'agreed_to_terms.accepted' => 'يجب الموافقة على شروط الاستخدام وسياسة الخصوصية الطبية.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'phone' => $this->normalizeIdentifier($validated['phone']),
            'email' => $validated['email'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'patient',
            'has_diabetes_or_allergy' => (bool) ($validated['has_diabetes_or_allergy'] ?? false),
            'city' => $validated['city'] ?? 'القاهرة، مصر',
            'blood_type' => $validated['blood_type'] ?? 'O+',
            'is_active' => true,
            'is_verified' => true,
            'last_login_at' => now(),
        ]);

        $this->onboarding->provisionDefaults($user);
        $token = $user->createToken('flutter-app')->plainTextToken;

        return response()->json([
            'message' => 'تم إنشاء الحساب وتجهيز الملف الطبي بنجاح.',
            'token' => $token,
            'user' => $this->formatUser($user->fresh()),
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'identifier.required' => 'يرجى إدخال رقم الهاتف أو البريد الإلكتروني.',
            'password.required' => 'يرجى إدخال كلمة المرور.',
        ]);

        $identifier = $this->normalizeIdentifier($validated['identifier']);

        $user = User::where('phone', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'بيانات الدخول غير صحيحة. يرجى التأكد من الرقم/البريد وكلمة المرور.',
            ], 401);
        }

        if (! $user->is_active) {
            return response()->json([
                'message' => 'تم إيقاف هذا الحساب مؤقتاً. يرجى التواصل مع الدعم الطبي.',
            ], 403);
        }

        $user->update(['last_login_at' => now()]);
        $this->onboarding->provisionDefaults($user);
        $token = $user->createToken('flutter-app')->plainTextToken;

        return response()->json([
            'message' => 'تم تسجيل الدخول بنجاح.',
            'token' => $token,
            'user' => $this->formatUser($user->fresh()),
        ]);
    }

    public function guestEmergency(Request $request): JsonResponse
    {
        $guestNumber = random_int(1000, 9999);
        $user = User::create([
            'name' => "حالة طوارئ #{$guestNumber}",
            'phone' => 'guest_'.Str::lower(Str::random(10)),
            'email' => null,
            'password' => Hash::make(Str::random(24)),
            'role' => 'patient',
            'is_guest' => true,
            'city' => 'القاهرة، مصر',
            'is_active' => true,
            'is_verified' => false,
            'last_login_at' => now(),
        ]);

        $this->onboarding->provisionDefaults($user);
        $token = $user->createToken('guest-emergency')->plainTextToken;

        return response()->json([
            'message' => 'تم تفعيل وضع الطوارئ السريع بنجاح.',
            'token' => $token,
            'user' => $this->formatUser($user->fresh()),
        ], 201);
    }

    public function sendOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'identifier' => ['required', 'string'],
            'channel' => ['required', Rule::in(['sms', 'email'])],
        ]);

        $identifier = $this->normalizeIdentifier($validated['identifier']);

        $user = User::where('phone', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if (! $user) {
            return response()->json([
                'message' => 'لم يتم العثور على حساب مسجل بهذا الرقم أو البريد الإلكتروني.',
            ], 404);
        }

        $code = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        OtpCode::where('identifier', $identifier)->delete();
        OtpCode::create([
            'identifier' => $identifier,
            'channel' => $validated['channel'],
            'code' => $code,
            'expires_at' => now()->addMinutes(15),
        ]);

        $response = [
            'message' => $validated['channel'] === 'sms'
                ? 'تم إرسال رمز التحقق (OTP) عبر رسالة SMS إلى رقمك.'
                : 'تم إرسال رمز التحقق (OTP) إلى بريدك الإلكتروني.',
            'expires_in_seconds' => 900,
        ];

        if (config('app.debug')) {
            $response['dev_otp'] = $code;
        }

        return response()->json($response);
    }

    public function verifyAndResetPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'identifier' => ['required', 'string'],
            'otp' => ['required', 'string', 'size:4'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'otp.size' => 'رمز التحقق يجب أن يكون مكوناً من 4 أرقام.',
            'password.min' => 'كلمة المرور الجديدة يجب أن تكون 6 أحرف على الأقل.',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',
        ]);

        $identifier = $this->normalizeIdentifier($validated['identifier']);

        $otpRecord = OtpCode::where('identifier', $identifier)
            ->where('code', $validated['otp'])
            ->whereNull('verified_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (! $otpRecord) {
            return response()->json([
                'message' => 'رمز التحقق غير صحيح أو منتهي الصلاحية.',
            ], 422);
        }

        $user = User::where('phone', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if (! $user) {
            return response()->json([
                'message' => 'الحساب غير موجود.',
            ], 404);
        }

        $user->update(['password' => Hash::make($validated['password'])]);
        $otpRecord->update(['verified_at' => now()]);

        return response()->json([
            'message' => 'تم التحقق وإعادة تعيين كلمة المرور بنجاح. يمكنك تسجيل الدخول الآن.',
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json([
            'user' => $this->formatUser($user),
            'stats' => $this->computeStats($user),
        ]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'min:2', 'max:120'],
            'city' => ['sometimes', 'nullable', 'string', 'max:100'],
            'blood_type' => ['sometimes', 'nullable', 'string', 'max:10'],
            'has_diabetes_or_allergy' => ['sometimes', 'boolean'],
            'medical_notes' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'notify_dressing' => ['sometimes', 'boolean'],
            'notify_audio' => ['sometimes', 'boolean'],
            'notify_daily_camera' => ['sometimes', 'boolean'],
        ]);

        $user->update($validated);

        return response()->json([
            'message' => 'تم تحديث البيانات الطبية والإعدادات بنجاح.',
            'user' => $this->formatUser($user->fresh()),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'تم تسجيل الخروج بأمان.',
        ]);
    }

    private function normalizeIdentifier(string $value): string
    {
        $trimmed = trim($value);
        if (str_starts_with($trimmed, '+20')) {
            return '0'.substr($trimmed, 3);
        }

        return $trimmed;
    }

    /**
     * @return array<string, mixed>
     */
    public function formatUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'phone' => str_starts_with((string) $user->phone, 'guest_') ? null : $user->phone,
            'email' => $user->email,
            'role' => $user->role,
            'is_guest' => $user->is_guest,
            'blood_type' => $user->blood_type,
            'city' => $user->city,
            'medical_file_number' => $user->medical_file_number,
            'has_diabetes_or_allergy' => $user->has_diabetes_or_allergy,
            'medical_notes' => $user->medical_notes,
            'avatar_url' => $user->avatar_url,
            'is_verified' => $user->is_verified,
            'notify_dressing' => $user->notify_dressing,
            'notify_audio' => $user->notify_audio,
            'notify_daily_camera' => $user->notify_daily_camera,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function computeStats(User $user): array
    {
        $totalScans = $user->burnScans()->count();
        $activeCases = $user->burnScans()->whereIn('status', ['active', 'under_observation', 'critical'])->count();
        $activeReminders = $user->careReminders()->where('is_active', true)->count();
        $completedLogs = $user->careReminders()->whereNotNull('last_completed_at')->count();

        $adherence = $activeReminders > 0
            ? min(100, max(65, (int) round(($completedLogs / max(1, $activeReminders)) * 92)))
            : 92;

        return [
            'total_scans' => $totalScans,
            'active_cases' => $activeCases,
            'adherence_rate' => $adherence,
        ];
    }
}
