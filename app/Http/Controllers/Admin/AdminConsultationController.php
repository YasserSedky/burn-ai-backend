<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Consultation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminConsultationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Consultation::with(['user:id,name,phone,medical_file_number', 'hospital:id,name', 'burnScan:id,case_title,burn_degree_label', 'responder:id,name']);

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $consultations = $query->latest()->paginate(15)->withQueryString();

        return view('admin.consultations.index', compact('consultations'));
    }

    public function reply(Request $request, Consultation $consultation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,reviewed,scheduled,closed'],
            'admin_reply' => ['required', 'string', 'max:2000'],
        ]);

        $consultation->update([
            'status' => $validated['status'],
            'admin_reply' => $validated['admin_reply'],
            'responded_by' => auth()->id(),
            'responded_at' => now(),
        ]);

        AppNotification::create([
            'user_id' => $consultation->user_id,
            'title' => 'رد الطبيب على طلب الاستشارة',
            'body' => $validated['admin_reply'],
            'type' => 'consultation',
            'data' => ['consultation_id' => $consultation->id],
        ]);

        return back()->with('success', 'تم إرسال الرد الطبي وإشعار المريض بنجاح.');
    }
}
