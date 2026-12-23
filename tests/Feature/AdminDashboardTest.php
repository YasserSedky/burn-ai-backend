<?php

namespace Tests\Feature;

use App\Models\BurnScan;
use App\Models\Consultation;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_patient_cannot_access_admin_dashboard(): void
    {
        $patient = User::where('phone', '01023456789')->firstOrFail();

        $this->actingAs($patient)
            ->get('/admin')
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_view_dashboard_and_manage_records(): void
    {
        $this->post('/admin/login', [
            'email' => 'admin@burnai.eg',
            'password' => 'Admin@123456',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')->assertOk()->assertSee('لوحة القيادة الطبية');
        $this->get('/admin/users')->assertOk();
        $this->get('/admin/scans')->assertOk();
        $this->get('/admin/consultations')->assertOk();
        $this->get('/admin/guides')->assertOk();
        $this->get('/admin/hospitals')->assertOk();
        $this->get('/admin/notifications')->assertOk();

        $scan = BurnScan::firstOrFail();
        $this->patch("/admin/scans/{$scan->id}", [
            'burn_degree' => 'second_superficial',
            'burn_degree_label' => 'حرق من الدرجة الثانية السطحية',
            'status' => 'under_observation',
            'healing_progress' => 82,
            'doctor_notes' => 'تحسن ممتاز في الأنسجة.',
        ])->assertRedirect();

        $this->assertSame(82, $scan->fresh()->healing_progress);

        $consultation = Consultation::where('status', 'pending')->firstOrFail();
        $this->patch("/admin/consultations/{$consultation->id}/reply", [
            'status' => 'reviewed',
            'admin_reply' => 'يرجى الحضور لعيادة الحروق غداً الساعة 10 صباحاً.',
        ])->assertRedirect();

        $this->assertSame('reviewed', $consultation->fresh()->status);
    }

    public function test_doctor_can_access_clinical_web_routes_but_not_strict_admin_routes(): void
    {
        $doctor = User::where('email', 'doctor@burnai.eg')->firstOrFail();

        $this->actingAs($doctor)->get('/admin')->assertOk();
        $this->actingAs($doctor)->get('/admin/scans')->assertOk();
        $this->actingAs($doctor)->get('/admin/consultations')->assertOk();

        $this->actingAs($doctor)->get('/admin/users')->assertForbidden();
        $this->actingAs($doctor)->get('/admin/guides')->assertForbidden();
        $this->actingAs($doctor)->get('/admin/hospitals')->assertForbidden();
    }
}
