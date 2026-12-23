@extends('admin.layouts.app')

@section('title', 'إرسال التنبيهات')
@section('heading', 'إدارة وإرسال التنبيهات للمرضى')
@section('subheading', 'إرسال إشعارات طبية فورية إلى مريض محدد أو جميع المرضى')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 h-fit">
            <h3 class="font-extrabold text-[#00464E] mb-4">إرسال تنبيه جديد</h3>
            <form action="{{ route('admin.notifications.send') }}" method="POST" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block font-bold mb-1">المستلم</label>
                    <select name="target_user_id" class="w-full px-3 py-2.5 rounded-xl border border-slate-200">
                        <option value="all">جميع المرضى النشطين</option>
                        @foreach($patients as $p)
                            <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->medical_file_number }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold mb-1">نوع التنبيه</label>
                    <select name="type" class="w-full px-3 py-2.5 rounded-xl border border-slate-200">
                        <option value="system">توجيه طبي عام</option>
                        <option value="reminder">تذكير رعاية وضمادات</option>
                        <option value="consultation">متابعة استشارة</option>
                        <option value="emergency">تنبيه طارئ</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold mb-1">العنوان</label>
                    <input type="text" name="title" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200" placeholder="عنوان الإشعار">
                </div>
                <div>
                    <label class="block font-bold mb-1">نص الرسالة</label>
                    <textarea name="body" rows="4" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200" placeholder="تفاصيل التوجيه الطبي..."></textarea>
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-[#005F6A] text-white font-extrabold">إرسال الإشعار</button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 font-extrabold text-slate-800">أحدث الإشعارات المرسلة</div>
            <div class="divide-y divide-slate-100">
                @foreach($recentNotifications as $n)
                    <div class="p-4 flex items-start justify-between gap-4">
                        <div>
                            <p class="font-bold text-sm text-slate-800">{{ $n->title }}</p>
                            <p class="text-xs text-slate-600 mt-1">{{ $n->body }}</p>
                            <p class="text-[11px] text-slate-400 mt-1">إلى: {{ $n->user->name ?? 'مريض' }} • {{ $n->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="text-[11px] px-2.5 py-1 rounded-full font-bold {{ $n->is_read ? 'bg-slate-100 text-slate-500' : 'bg-[#E6F4F5] text-[#005F6A]' }}">
                            {{ $n->is_read ? 'مقروء' : 'غير مقروء' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
