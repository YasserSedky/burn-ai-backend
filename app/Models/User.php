<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'password',
        'role',
        'is_guest',
        'blood_type',
        'city',
        'medical_file_number',
        'has_diabetes_or_allergy',
        'medical_notes',
        'avatar_url',
        'is_active',
        'is_verified',
        'notify_dressing',
        'notify_audio',
        'notify_daily_camera',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_guest' => 'boolean',
            'has_diabetes_or_allergy' => 'boolean',
            'is_active' => 'boolean',
            'is_verified' => 'boolean',
            'notify_dressing' => 'boolean',
            'notify_audio' => 'boolean',
            'notify_daily_camera' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'doctor'], true);
    }

    public function burnScans(): HasMany
    {
        return $this->hasMany(BurnScan::class);
    }

    public function careReminders(): HasMany
    {
        return $this->hasMany(CareReminder::class);
    }

    public function emergencyContacts(): HasMany
    {
        return $this->hasMany(EmergencyContact::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class);
    }
}
