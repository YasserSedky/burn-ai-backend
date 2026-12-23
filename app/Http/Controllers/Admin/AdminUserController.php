<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserOnboardingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function __construct(private readonly UserOnboardingService $onboarding) {}

    public function index(Request $request): View
    {
        $query = User::withCount(['burnScans', 'consultations']);

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('medical_file_number', 'like', "%{$search}%");
            });
        }

        if ($role = $request->query('role')) {
            $query->where('role', $role);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30', 'unique:users,phone'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:patient,doctor,admin'],
            'city' => ['nullable', 'string', 'max:100'],
            'blood_type' => ['nullable', 'string', 'max:10'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?: null,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'city' => $validated['city'] ?? 'القاهرة، مصر',
            'blood_type' => $validated['blood_type'] ?? 'O+',
            'is_active' => true,
            'is_verified' => true,
        ]);

        $this->onboarding->provisionDefaults($user);

        return back()->with('success', "تم إنشاء حساب {$user->name} بنجاح.");
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'لا يمكنك تعطيل حسابك الحالي.']);
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', 'تم تحديث حالة الحساب بنجاح.');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:patient,doctor,admin'],
        ]);

        if ($user->id === auth()->id() && $validated['role'] !== 'admin') {
            return back()->withErrors(['error' => 'لا يمكنك خفض صلاحيات حسابك الحالي.']);
        }

        $user->update(['role' => $validated['role']]);

        return back()->with('success', 'تم تحديث صلاحية المستخدم بنجاح.');
    }
}
