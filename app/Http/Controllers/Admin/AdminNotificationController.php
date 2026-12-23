<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminNotificationController extends Controller
{
    public function index(): View
    {
        $patients = User::where('role', 'patient')->where('is_active', true)->orderBy('name')->get(['id', 'name', 'medical_file_number', 'phone']);
        $recentNotifications = AppNotification::with('user:id,name')->latest()->limit(25)->get();

        return view('admin.notifications.index', compact('patients', 'recentNotifications'));
    }

    public function send(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'target_user_id' => ['required', 'string'],
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:1000'],
            'type' => ['required', 'in:system,reminder,emergency,consultation'],
        ]);

        if ($validated['target_user_id'] === 'all') {
            $users = User::where('role', 'patient')->where('is_active', true)->get(['id']);
            foreach ($users as $u) {
                AppNotification::create([
                    'user_id' => $u->id,
                    'title' => $validated['title'],
                    'body' => $validated['body'],
                    'type' => $validated['type'],
                ]);
            }

            return back()->with('success', "تم إرسال التنبيه إلى جميع المرضى ({$users->count()}).");
        }

        $patient = User::findOrFail($validated['target_user_id']);
        AppNotification::create([
            'user_id' => $patient->id,
            'title' => $validated['title'],
            'body' => $validated['body'],
            'type' => $validated['type'],
        ]);

        return back()->with('success', "تم إرسال التنبيه إلى {$patient->name} بنجاح.");
    }
}
