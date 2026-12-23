<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CareReminder;
use App\Models\ReminderLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CareReminderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $reminders = $user->careReminders()
            ->with(['logs' => fn ($q) => $q->latest('completed_at')->limit(5)])
            ->orderByDesc('is_active')
            ->orderBy('next_due_at')
            ->get();

        return response()->json([
            'reminders' => $reminders,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:500'],
            'type' => ['nullable', 'in:dressing,ointment,medication,photo_check'],
            'frequency_label' => ['required', 'string', 'max:120'],
            'burn_scan_id' => ['nullable', 'exists:burn_scans,id'],
            'hours_until_next' => ['nullable', 'integer', 'min:1', 'max:168'],
        ], [
            'title.required' => 'يرجى إدخال عنوان التذكير.',
            'frequency_label.required' => 'يرجى تحديد التكرار أو الموعد.',
        ]);

        $hours = $validated['hours_until_next'] ?? 12;

        $reminder = CareReminder::create([
            'user_id' => $request->user()->id,
            'burn_scan_id' => $validated['burn_scan_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'type' => $validated['type'] ?? 'dressing',
            'frequency_label' => $validated['frequency_label'],
            'next_due_at' => now()->addHours($hours),
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'تم إضافة التذكير إلى جدول الرعاية اليومي بنجاح.',
            'reminder' => $reminder,
        ], 201);
    }

    public function update(Request $request, CareReminder $careReminder): JsonResponse
    {
        if ($careReminder->user_id !== $request->user()->id) {
            return response()->json(['message' => 'غير مصرح.'], 403);
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:180'],
            'description' => ['sometimes', 'nullable', 'string', 'max:500'],
            'frequency_label' => ['sometimes', 'string', 'max:120'],
            'is_active' => ['sometimes', 'boolean'],
            'doses' => ['sometimes', 'nullable', 'array'],
        ]);

        $careReminder->update($validated);

        return response()->json([
            'message' => 'تم تحديث التذكير بنجاح.',
            'reminder' => $careReminder->fresh(),
        ]);
    }

    public function complete(Request $request, CareReminder $careReminder): JsonResponse
    {
        if ($careReminder->user_id !== $request->user()->id) {
            return response()->json(['message' => 'غير مصرح.'], 403);
        }

        $validated = $request->validate([
            'dose_key' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $doses = $careReminder->doses;
        if (is_array($doses) && ! empty($validated['dose_key'])) {
            $doses = array_map(function ($dose) use ($validated) {
                if (($dose['key'] ?? null) === $validated['dose_key']) {
                    $dose['done'] = true;
                }

                return $dose;
            }, $doses);
        }

        $careReminder->update([
            'doses' => $doses,
            'last_completed_at' => now(),
            'next_due_at' => now()->addHours($careReminder->type === 'ointment' ? 6 : 12),
        ]);

        $log = ReminderLog::create([
            'care_reminder_id' => $careReminder->id,
            'user_id' => $request->user()->id,
            'dose_key' => $validated['dose_key'] ?? null,
            'notes' => $validated['notes'] ?? 'تم تنفيذ الرعاية في الموعد المحدد',
            'completed_at' => now(),
        ]);

        return response()->json([
            'message' => 'تم تسجيل إتمام الرعاية بنجاح!',
            'reminder' => $careReminder->fresh(),
            'log' => $log,
        ]);
    }

    public function destroy(Request $request, CareReminder $careReminder): JsonResponse
    {
        if ($careReminder->user_id !== $request->user()->id) {
            return response()->json(['message' => 'غير مصرح.'], 403);
        }

        $careReminder->delete();

        return response()->json([
            'message' => 'تم حذف التذكير.',
        ]);
    }
}
