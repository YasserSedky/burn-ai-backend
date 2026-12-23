<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\CareReminder;
use App\Models\EmergencyContact;
use App\Models\User;
use Illuminate\Support\Str;

class UserOnboardingService
{
    public function generateFileNumber(): string
    {
        do {
            $code = '#EG-'.random_int(10000, 99999);
        } while (User::where('medical_file_number', $code)->exists());

        return $code;
    }

    public function provisionDefaults(User $user): void
    {
        if (! $user->medical_file_number) {
            $user->update(['medical_file_number' => $this->generateFileNumber()]);
        }

        if ($user->careReminders()->count() === 0) {
            CareReminder::create([
                'user_id' => $user->id,
                'title' => 'تغيير الضمادة وتنظيف الجرح بمحلول الملح',
                'description' => 'تنظيف دقيق بمحلول فسيولوجي معقم 0.9% وتجديد الشاش الفازليني المعقم.',
                'type' => 'dressing',
                'frequency_label' => 'كل 12 ساعة',
                'next_due_at' => now()->addHours(6),
                'is_active' => true,
                'last_completed_at' => now()->subHours(6),
            ]);

            CareReminder::create([
                'user_id' => $user->id,
                'title' => 'وضع مرهم الترطيب المهدئ (ميبو / كريم حروق)',
                'description' => 'طبقة رقيقة متساوية بسمك 1 ملم فوق موضع الحرق لتسريع تجدد الخلايا.',
                'type' => 'ointment',
                'frequency_label' => '3 مرات يومياً',
                'next_due_at' => now()->addHours(3),
                'is_active' => true,
                'doses' => [
                    ['key' => 'morning', 'label' => 'الصباح', 'done' => true],
                    ['key' => 'noon', 'label' => 'الظهيرة', 'done' => false],
                    ['key' => 'evening', 'label' => 'المساء', 'done' => false],
                ],
            ]);
        }

        if ($user->emergencyContacts()->count() === 0) {
            EmergencyContact::create([
                'user_id' => $user->id,
                'name' => 'هيئة الإسعاف المصرية',
                'relation' => 'طوارئ قومية (متاح 24/7 مجاناً)',
                'phone' => '123',
                'is_primary' => true,
            ]);
        }

        if ($user->appNotifications()->count() === 0 && ! $user->is_guest) {
            AppNotification::create([
                'user_id' => $user->id,
                'title' => 'مرحباً بك في منظومة علاج الحروق الذكي',
                'body' => 'تم تفعيل ملفك الطبي ('.($user->medical_file_number ?? Str::upper(Str::random(6))).') وتجهيز جدول العناية والتنبيهات اليومية.',
                'type' => 'system',
            ]);
        }
    }
}
