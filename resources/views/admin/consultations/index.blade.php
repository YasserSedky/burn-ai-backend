@extends('admin.layouts.app')

@section('title', 'الاستشارات الطبية')
@section('heading', 'إدارة الاستشارات الطبية والتحويلات')
@section('subheading', 'الرد على استفسارات المرضى وتوجيههم للمراكز المتخصصة')

@section('content')
    <div class="space-y-4">
        @forelse($consultations as $c)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-extrabold text-base text-slate-800">{{ $c->user->name ?? 'مريض' }}</h3>
                            <span class="text-xs px-2.5 py-0.5 rounded-full font-bold {{ $c->urgency === 'critical' ? 'bg-red-100 text-red-700' : ($c->urgency === 'urgent' ? 'bg-amber-100 text-amber-700' : 'bg-sky-100 text-sky-700') }}">
                                {{ $c->urgency === 'critical' ? 'حرج' : ($c->urgency === 'urgent' ? 'عاجل' : 'عادي') }}
                            </span>
                            <span class="text-xs px-2.5 py-0.5 rounded-full font-bold bg-slate-100 text-slate-700">{{ $c->status }}</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            الملف: {{ $c->user->medical_file_number ?? '—' }} • المركز: {{ $c->hospital->name ?? 'غير محدد' }}
                            @if($c->burnScan) • الفحص: {{ $c->burnScan->case_title }} @endif
                        </p>
                    </div>
                    <span class="text-xs text-slate-400">{{ $c->created_at->diffForHumans() }}</span>
                </div>

                <div class="bg-slate-50 rounded-xl p-4 text-sm text-slate-700 mb-4">
                    <span class="font-bold text-slate-900">ملاحظة المريض:</span> {{ $c->patient_notes }}
                </div>

                <form action="{{ route('admin.consultations.reply', $c) }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                    @csrf @method('PATCH')
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-600 mb-1">رد الطبيب / التوصية الطبية</label>
                        <input type="text" name="admin_reply" value="{{ $c->admin_reply }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm" placeholder="اكتب التوجيه الطبي للمريض...">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">الحالة</label>
                        <select name="status" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm">
                            <option value="reviewed" @selected($c->status==='reviewed')>تمت المراجعة</option>
                            <option value="scheduled" @selected($c->status==='scheduled')>تم تحديد موعد</option>
                            <option value="closed" @selected($c->status==='closed')>مغلق</option>
                            <option value="pending" @selected($c->status==='pending')>قيد الانتظار</option>
                        </select>
                    </div>
                    <button type="submit" class="py-2.5 px-4 rounded-xl bg-[#005F6A] hover:bg-[#00464E] text-white font-bold text-sm">
                        إرسال الرد للمريض
                    </button>
                </form>
            </div>
        @empty
            <div class="bg-white rounded-2xl p-10 text-center text-slate-400">لا توجد طلبات استشارة حالياً.</div>
        @endforelse
        <div>{{ $consultations->links() }}</div>
    </div>
@endsection
