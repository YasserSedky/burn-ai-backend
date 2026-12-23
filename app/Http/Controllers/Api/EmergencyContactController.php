<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmergencyContact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EmergencyContactController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $contacts = $request->user()
            ->emergencyContacts()
            ->orderByDesc('is_primary')
            ->get();

        return response()->json([
            'contacts' => $contacts,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'relation' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'max:30'],
            'is_primary' => ['sometimes', 'boolean'],
        ], [
            'name.required' => 'يرجى إدخال اسم جهة الاتصال.',
            'relation.required' => 'يرجى تحديد الصفة أو القرابة.',
            'phone.required' => 'يرجى إدخال رقم الهاتف.',
        ]);

        if (! empty($validated['is_primary'])) {
            $request->user()->emergencyContacts()->update(['is_primary' => false]);
        }

        $contact = $request->user()->emergencyContacts()->create([
            'name' => $validated['name'],
            'relation' => $validated['relation'],
            'phone' => $validated['phone'],
            'is_primary' => (bool) ($validated['is_primary'] ?? false),
        ]);

        return response()->json([
            'message' => 'تمت إضافة جهة الطوارئ بنجاح.',
            'contact' => $contact,
        ], 201);
    }

    public function destroy(Request $request, EmergencyContact $emergencyContact): JsonResponse
    {
        if ($emergencyContact->user_id !== $request->user()->id) {
            return response()->json(['message' => 'غير مصرح.'], 403);
        }

        $emergencyContact->delete();

        return response()->json([
            'message' => 'تم حذف جهة الاتصال.',
        ]);
    }
}
