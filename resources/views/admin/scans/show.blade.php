@extends('admin.layouts.app')

@section('title', 'مراجعة فحص الحرق')
@section('heading', $scan->case_title)
@section('subheading', 'ملف المريض: '.($scan->user->name ?? '').' • '.($scan->user->medical_file_number ?? ''))

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold {{ $scan->is_critical ? 'bg-red-100 text-red-700' : 'bg-sky-100 text-sky-800' }}">
                        {{ $scan->burn_degree_label }}
                    </span>
                    <a href="{{ route('reports.scan', $scan) }}" target="_blank" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-extrabold text-slate-700">
                        🖨️ طباعة التقرير الطبي
                    </a>
                </div>

                @if($scan->image_url)
                    <img src="{{ $scan->image_url }}" alt="Scan Image" class="w-full max-h-80 object-cover rounded-2xl border border-slate-200">
                @else
                    <div class="p-6 rounded-2xl bg-slate-50 border border-dashed border-slate-300 text-center text-xs text-slate-500">
                        فحص سريري مسجل بدون صورة مرفوعة
                    </div>
                @endif

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                    <div class="p-3 rounded-xl bg-slate-50">
                        <p class="text-[11px] text-slate-500">العمق</p>
                        <p class="font-extrabold text-sm text-slate-800 mt-1">{{ $scan->estimated_depth }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50">
                        <p class="text-[11px] text-slate-500">المساحة TBSA</p>
                        <p class="font-extrabold text-sm text-slate-800 mt-1">~ {{ $scan->tbsa_percentage }}%</p>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50">
                        <p class="text-[11px] text-slate-500">احتمال التندب</p>
                        <p class="font-extrabold text-sm text-slate-800 mt-1">{{ $scan->scarring_risk }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50">
                        <p class="text-[11px] text-slate-500">دقة الذكاء</p>
                        <p class="font-extrabold text-sm text-[#005F6A] mt-1">{{ $scan->confidence_score }}%</p>
                    </div>
                </div>

                <div>
                    <h4 class="font-extrabold text-sm text-slate-800 mb-1">الملخص السريري</h4>
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $scan->ai_summary }}</p>
                </div>
            </div>
        </div>

        <!-- Doctor Review Form -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 h-fit">
            <h3 class="font-extrabold text-[#00464E] mb-4">اعتماد ومراجعة الطبيب</h3>
            <form action="{{ route('admin.scans.update', $scan) }}" method="POST" class="space-y-4 text-sm">
                @csrf @method('PATCH')
                <div>
                    <label class="block font-bold mb-1">درجة الحرق</label>
                    <select name="burn_degree" class="w-full px-3 py-2.5 rounded-xl border border-slate-200">
                        <option value="first" @selected($scan->burn_degree==='first')>الدرجة الأولى</option>
                        <option value="second_superficial" @selected($scan->burn_degree==='second_superficial')>الثانية السطحية</option>
                        <option value="second_deep" @selected($scan->burn_degree==='second_deep')>الثانية العميقة</option>
                        <option value="third" @selected($scan->burn_degree==='third')>الدرجة الثالثة</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold mb-1">الوصف الطبي للدرجة</label>
                    <input type="text" name="burn_degree_label" value="{{ $scan->burn_degree_label }}" class="w-full px-3 py-2.5 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="block font-bold mb-1">حالة المتابعة</label>
                    <select name="status" class="w-full px-3 py-2.5 rounded-xl border border-slate-200">
                        <option value="active" @selected($scan->status==='active')>نشط</option>
                        <option value="under_observation" @selected($scan->status==='under_observation')>تحت الملاحظة</option>
                        <option value="healed" @selected($scan->status==='healed')>تم الشفاء</option>
                        <option value="critical" @selected($scan->status==='critical')>حالة حرجة</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold mb-1">نسبة التعافي (%)</label>
                    <input type="number" name="healing_progress" min="0" max="100" value="{{ $scan->healing_progress }}" class="w-full px-3 py-2.5 rounded-xl border border-slate-200">
                </div>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 font-bold text-xs">
                        <input type="checkbox" name="is_critical" value="1" @checked($scan->is_critical)>
                        <span>تصنيف كحالة حرجة</span>
                    </label>
                    <label class="flex items-center gap-2 font-bold text-xs">
                        <input type="checkbox" name="infection_signs" value="1" @checked($scan->infection_signs)>
                        <span>علامات عدوى</span>
                    </label>
                </div>
                <div>
                    <label class="block font-bold mb-1">ملاحظات وتوصيات الطبيب</label>
                    <textarea name="doctor_notes" rows="4" class="w-full px-3 py-2.5 rounded-xl border border-slate-200">{{ $scan->doctor_notes }}</textarea>
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-[#005F6A] hover:bg-[#00464E] text-white font-extrabold">
                    حفظ المراجعة وإشعار المريض
                </button>
            </form>
        </div>
    </div>
@endsection
