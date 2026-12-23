<?php

namespace Tests\Feature;

use App\Models\BurnScan;
use App\Models\FirstAidGuide;
use App\Models\Hospital;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BurnAiApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_health_endpoint_returns_ok(): void
    {
        $this->getJson('/api/v1/health')
            ->assertOk()
            ->assertJsonPath('status', 'ok');
    }

    public function test_patient_can_register_and_receives_token_and_default_onboarding(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'مريم طارق',
            'phone' => '01099887766',
            'email' => 'mariam@example.com',
            'password' => 'Secret123',
            'password_confirmation' => 'Secret123',
            'has_diabetes_or_allergy' => true,
            'agreed_to_terms' => true,
        ]);

        $response->assertCreated()
            ->assertJsonStructure(['token', 'user' => ['id', 'name', 'medical_file_number']]);

        $user = User::where('phone', '01099887766')->firstOrFail();
        $this->assertTrue($user->has_diabetes_or_allergy);
        $this->assertGreaterThan(0, $user->careReminders()->count());
        $this->assertGreaterThan(0, $user->emergencyContacts()->count());
    }

    public function test_patient_can_login_with_phone_and_fetch_dashboard(): void
    {
        $login = $this->postJson('/api/v1/auth/login', [
            'identifier' => '01023456789',
            'password' => 'Patient@123456',
        ])->assertOk();

        $token = $login->json('token');

        $this->withToken($token)
            ->getJson('/api/v1/dashboard')
            ->assertOk()
            ->assertJsonPath('user.name', 'أحمد الشناوي')
            ->assertJsonStructure([
                'user',
                'stats' => ['total_scans', 'active_cases', 'adherence_rate'],
                'latest_scan',
                'next_reminder',
                'featured_guides',
                'featured_hospitals',
            ]);
    }

    public function test_guest_emergency_creates_token_and_allows_scan_upload(): void
    {
        Storage::fake('public');

        $guest = $this->postJson('/api/v1/auth/guest-emergency')
            ->assertCreated();

        $token = $guest->json('token');
        $image = UploadedFile::fake()->image('burn.jpg', 200, 200);

        $scanResponse = $this->withToken($token)
            ->postJson('/api/v1/scans', [
                'burn_cause' => 'لهب / نار',
                'body_location' => 'الذراع / اليد',
                'image' => $image,
            ]);

        $scanResponse->assertCreated()
            ->assertJsonPath('scan.burn_cause', 'لهب / نار')
            ->assertJsonPath('scan.burn_degree', 'pending_ai')
            ->assertJsonPath('scan.confidence_score', 0)
            ->assertJsonStructure([
                'scan' => ['id', 'burn_degree', 'burn_degree_label', 'tbsa_percentage', 'first_aid_steps', 'warnings'],
            ]);

        $scanId = $scanResponse->json('scan.id');
        $this->assertNotNull(BurnScan::find($scanId));
    }

    public function test_external_ai_model_endpoint_is_called_when_configured(): void
    {
        Storage::fake('public');
        config(['services.ai_model.endpoint' => 'https://ai.burn.local/predict']);

        Http::fake([
            'https://ai.burn.local/predict' => Http::response([
                'burn_degree' => 'second_superficial',
                'burn_degree_label' => 'حرق درجة ثانية سطحي (من المودل)',
                'estimated_depth' => 'سطحي',
                'tbsa_percentage' => 4.2,
                'scarring_risk' => 'منخفض',
                'confidence_score' => 97,
                'ai_summary' => 'نتيجة مباشرة من مودل الذكاء الاصطناعي.',
            ], 200),
        ]);

        $token = $this->postJson('/api/v1/auth/login', [
            'identifier' => '01023456789',
            'password' => 'Patient@123456',
        ])->json('token');

        $image = UploadedFile::fake()->image('raw_burn.jpg', 300, 300);

        $this->withToken($token)
            ->postJson('/api/v1/scans', [
                'burn_cause' => 'سائل ساخن',
                'body_location' => 'الذراع / اليد',
                'image' => $image,
            ])
            ->assertCreated()
            ->assertJsonPath('scan.burn_degree', 'second_superficial')
            ->assertJsonPath('scan.confidence_score', 97)
            ->assertJsonPath('scan.burn_degree_label', 'حرق درجة ثانية سطحي (من المودل)');

        Http::assertSentCount(1);
    }

    public function test_forgot_password_otp_flow_resets_password(): void
    {
        $otpRes = $this->postJson('/api/v1/auth/forgot-password/send-otp', [
            'identifier' => '01023456789',
            'channel' => 'sms',
        ])->assertOk();

        $otp = $otpRes->json('dev_otp');
        $this->assertSame(4, strlen($otp));

        $this->postJson('/api/v1/auth/forgot-password/verify-reset', [
            'identifier' => '01023456789',
            'otp' => $otp,
            'password' => 'NewPass123',
            'password_confirmation' => 'NewPass123',
        ])->assertOk();

        $this->postJson('/api/v1/auth/login', [
            'identifier' => '01023456789',
            'password' => 'NewPass123',
        ])->assertOk();
    }

    public function test_reminders_consultations_contacts_and_guides_work_end_to_end(): void
    {
        $token = $this->postJson('/api/v1/auth/login', [
            'identifier' => '01023456789',
            'password' => 'Patient@123456',
        ])->json('token');

        $this->getJson('/api/v1/first-aid-guides')
            ->assertOk()
            ->assertJsonCount(FirstAidGuide::count(), 'guides');

        $this->getJson('/api/v1/hospitals?governorate=القاهرة')
            ->assertOk();

        $reminder = $this->withToken($token)->postJson('/api/v1/reminders', [
            'title' => 'تنظيف الحرق المسائي',
            'frequency_label' => 'كل 12 ساعة',
            'type' => 'dressing',
        ])->assertCreated()->json('reminder');

        $this->withToken($token)
            ->postJson("/api/v1/reminders/{$reminder['id']}/complete", ['notes' => 'تم بنجاح'])
            ->assertOk();

        $hospital = Hospital::first();
        $this->withToken($token)->postJson('/api/v1/consultations', [
            'hospital_id' => $hospital->id,
            'patient_notes' => 'هل أحتاج لمضاد حيوي موضعي؟',
            'urgency' => 'urgent',
        ])->assertCreated();

        $contact = $this->withToken($token)->postJson('/api/v1/emergency-contacts', [
            'name' => 'أخي محمد',
            'relation' => 'قريب من الدرجة الأولى',
            'phone' => '01011223344',
        ])->assertCreated()->json('contact');

        $this->withToken($token)
            ->deleteJson("/api/v1/emergency-contacts/{$contact['id']}")
            ->assertOk();
    }

    public function test_doctor_can_access_clinical_portal_write_recommendations_and_patient_sees_them(): void
    {
        $patientToken = $this->postJson('/api/v1/auth/login', [
            'identifier' => '01023456789',
            'password' => 'Patient@123456',
        ])->json('token');

        $this->withToken($patientToken)
            ->getJson('/api/v1/clinical/patients')
            ->assertForbidden();

        $this->app['auth']->forgetGuards();

        $doctorLogin = $this->postJson('/api/v1/auth/login', [
            'identifier' => 'doctor@burnai.eg',
            'password' => 'Doctor@123456',
        ])->assertOk();

        $doctorToken = $doctorLogin->json('token');
        $this->assertSame('doctor', $doctorLogin->json('user.role'));

        $this->withToken($doctorToken)->getJson('/api/v1/clinical/overview')->assertOk();
        $this->withToken($doctorToken)->getJson('/api/v1/clinical/patients')->assertOk();
        $this->withToken($doctorToken)->getJson('/api/v1/clinical/consultations')->assertOk();

        $this->withToken($doctorToken)->getJson('/api/v1/admin/users')->assertForbidden();

        $patient = User::where('phone', '01023456789')->firstOrFail();
        $scan = $patient->burnScans()->latest()->firstOrFail();
        $this->withToken($doctorToken)
            ->patchJson("/api/v1/clinical/scans/{$scan->id}", [
                'doctor_notes' => 'توصية استشاري: استخدام مرهم ميبو مرتين يومياً.',
                'healing_progress' => 88,
                'status' => 'under_observation',
                'infection_signs' => false,
                'is_critical' => false,
            ])
            ->assertOk()
            ->assertJsonPath('scan.doctor_notes', 'توصية استشاري: استخدام مرهم ميبو مرتين يومياً.')
            ->assertJsonPath('scan.reviewer.name', 'د. كريم عبد الرحمن');

        $this->app['auth']->forgetGuards();

        $this->withToken($patientToken)
            ->getJson('/api/v1/dashboard')
            ->assertOk()
            ->assertJsonPath('latest_scan.doctor_notes', 'توصية استشاري: استخدام مرهم ميبو مرتين يومياً.');
    }

    public function test_admin_can_manage_users_guides_hospitals_and_notifications_via_api(): void
    {
        $adminLogin = $this->postJson('/api/v1/auth/login', [
            'identifier' => 'admin@burnai.eg',
            'password' => 'Admin@123456',
        ])->assertOk();

        $token = $adminLogin->json('token');
        $this->assertSame('admin', $adminLogin->json('user.role'));

        $this->withToken($token)->getJson('/api/v1/admin/users')->assertOk();
        $this->withToken($token)->getJson('/api/v1/admin/guides')->assertOk();

        $this->withToken($token)->postJson('/api/v1/admin/notifications', [
            'target' => 'all',
            'title' => 'إرشاد وقائي',
            'body' => 'احرص على تغيير الضمادات المعقمة في موعدها.',
            'type' => 'system',
        ])->assertCreated();
    }
}
