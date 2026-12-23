<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hospital;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminHospitalController extends Controller
{
    public function index(): View
    {
        $hospitals = Hospital::orderByDesc('has_tissue_bank')->orderBy('governorate')->get();

        return view('admin.hospitals.index', compact('hospitals'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'governorate' => ['required', 'string', 'max:60'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'hotline' => ['nullable', 'string', 'max:20'],
            'type' => ['required', 'in:specialized_burn_center,university_hospital,general_er'],
        ]);

        Hospital::create([
            ...$validated,
            'has_tissue_bank' => $request->boolean('has_tissue_bank'),
            'is_24_7' => $request->boolean('is_24_7', true),
            'is_active' => true,
        ]);

        return back()->with('success', 'تم إضافة المركز الطبي بنجاح.');
    }

    public function update(Request $request, Hospital $hospital): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'governorate' => ['required', 'string', 'max:60'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'hotline' => ['nullable', 'string', 'max:20'],
            'type' => ['required', 'in:specialized_burn_center,university_hospital,general_er'],
        ]);

        $hospital->update([
            ...$validated,
            'has_tissue_bank' => $request->boolean('has_tissue_bank'),
            'is_24_7' => $request->boolean('is_24_7'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'تم تحديث بيانات المستشفى بنجاح.');
    }

    public function destroy(Hospital $hospital): RedirectResponse
    {
        $hospital->delete();

        return back()->with('success', 'تم حذف المستشفى.');
    }
}
