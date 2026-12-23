@extends('admin.layouts.app')

@section('title', 'المرضى والأطباء')
@section('heading', 'إدارة المرضى والأطباء')
@section('subheading', 'استعراض الحسابات، إضافة أطباء ومسؤولين، والتحكم في حالة التفعيل')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Users Table -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex flex-wrap gap-3 items-center justify-between">
                <form method="GET" class="flex flex-wrap gap-2 flex-1">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="بحث بالاسم، الهاتف، أو رقم الملف..."
                           class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm flex-1 min-w-[180px]">
                    <select name="role" class="px-3 py-2 rounded-xl border border-slate-200 text-sm">
                        <option value="">كل الأدوار</option>
                        <option value="patient" @selected(request('role')==='patient')>مريض</option>
                        <option value="doctor" @selected(request('role')==='doctor')>طبيب</option>
                        <option value="admin" @selected(request('role')==='admin')>مسؤول</option>
                    </select>
                    <button class="px-4 py-2 rounded-xl bg-[#005F6A] text-white text-sm font-bold">بحث</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-right">
                    <thead class="bg-slate-50 text-slate-600 font-bold text-xs">
                        <tr>
                            <th class="p-3.5">الاسم والملف</th>
                            <th class="p-3.5">الهاتف / البريد</th>
                            <th class="p-3.5">الدور</th>
                            <th class="p-3.5">الفحوصات</th>
                            <th class="p-3.5">الحالة</th>
                            <th class="p-3.5">إجراء</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($users as $u)
                            <tr class="hover:bg-slate-50/70">
                                <td class="p-3.5">
                                    <p class="font-extrabold text-slate-800">{{ $u->name }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $u->medical_file_number ?? '—' }} • {{ $u->city ?? '' }}</p>
                                </td>
                                <td class="p-3.5 text-xs">
                                    <p dir="ltr" class="text-right font-semibold">{{ $u->phone ?? '—' }}</p>
                                    <p class="text-slate-400">{{ $u->email ?? '—' }}</p>
                                </td>
                                <td class="p-3.5">
                                    <form action="{{ route('admin.users.role', $u) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <select name="role" onchange="this.form.submit()" class="text-xs font-bold px-2 py-1 rounded-lg border border-slate-200 bg-white">
                                            <option value="patient" @selected($u->role==='patient')>مريض</option>
                                            <option value="doctor" @selected($u->role==='doctor')>طبيب</option>
                                            <option value="admin" @selected($u->role==='admin')>مسؤول</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="p-3.5 text-xs font-bold text-[#005F6A]">{{ $u->burn_scans_count }}</td>
                                <td class="p-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $u->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                        {{ $u->is_active ? 'نشط' : 'موقوف' }}
                                    </span>
                                </td>
                                <td class="p-3.5">
                                    <form action="{{ route('admin.users.toggle', $u) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="text-xs font-bold px-3 py-1.5 rounded-lg {{ $u->is_active ? 'bg-red-50 text-red-700 hover:bg-red-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                            {{ $u->is_active ? 'إيقاف' : 'تفعيل' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">{{ $users->links() }}</div>
        </div>

        <!-- Add User / Doctor / Admin -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 h-fit">
            <h3 class="font-extrabold text-[#00464E] mb-4">إضافة حساب جديد</h3>
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">الاسم بالكامل</label>
                    <input type="text" name="name" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">البريد الإلكتروني</label>
                    <input type="email" name="email" required dir="ltr" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-left">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">رقم الهاتف</label>
                    <input type="text" name="phone" dir="ltr" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-left" placeholder="010xxxxxxxx">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">كلمة المرور</label>
                    <input type="password" name="password" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">الصلاحية</label>
                        <select name="role" class="w-full px-3 py-2.5 rounded-xl border border-slate-200">
                            <option value="patient">مريض</option>
                            <option value="doctor">طبيب</option>
                            <option value="admin">مسؤول</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">فصيلة الدم</label>
                        <select name="blood_type" class="w-full px-3 py-2.5 rounded-xl border border-slate-200">
                            <option value="O+">O+</option><option value="A+">A+</option><option value="B+">B+</option><option value="AB+">AB+</option>
                            <option value="O-">O-</option><option value="A-">A-</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#005F6A] hover:bg-[#00464E] text-white font-bold">
                    حفظ وإنشاء الحساب
                </button>
            </form>
        </div>
    </div>
@endsection
