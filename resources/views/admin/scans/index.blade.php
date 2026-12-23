@extends('admin.layouts.app')

@section('title', 'فحوصات الحروق')
@section('heading', 'فحوصات الذكاء الاصطناعي للحروق')
@section('subheading', 'مراجعة التحليلات السريرية، تحديث نسب التعافي، وإضافة ملاحظات الأطباء')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <form method="GET" class="flex flex-wrap gap-2">
                <select name="degree" class="px-3 py-2 rounded-xl border border-slate-200 text-sm">
                    <option value="">كل الدرجات</option>
                    <option value="first" @selected(request('degree')==='first')>درجة أولى</option>
                    <option value="second_superficial" @selected(request('degree')==='second_superficial')>ثانية سطحية</option>
                    <option value="second_deep" @selected(request('degree')==='second_deep')>ثانية عميقة</option>
                    <option value="third" @selected(request('degree')==='third')>درجة ثالثة</option>
                </select>
                <select name="status" class="px-3 py-2 rounded-xl border border-slate-200 text-sm">
                    <option value="">كل الحالات</option>
                    <option value="critical" @selected(request('status')==='critical')>حرج</option>
                    <option value="under_observation" @selected(request('status')==='under_observation')>تحت الملاحظة</option>
                    <option value="active" @selected(request('status')==='active')>نشط</option>
                    <option value="healed" @selected(request('status')==='healed')>تم الشفاء</option>
                </select>
                <label class="flex items-center gap-1.5 text-sm font-bold text-red-700 px-3 py-2 bg-red-50 rounded-xl">
                    <input type="checkbox" name="critical" value="1" @checked(request()->boolean('critical'))>
                    <span>الحرجة فقط</span>
                </label>
                <button class="px-4 py-2 rounded-xl bg-[#005F6A] text-white text-sm font-bold">تصفية</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-right">
                <thead class="bg-slate-50 text-slate-600 font-bold text-xs">
                    <tr>
                        <th class="p-3.5">الحالة والمريض</th>
                        <th class="p-3.5">التصنيف والعمق</th>
                        <th class="p-3.5">المساحة TBSA</th>
                        <th class="p-3.5">التعافي</th>
                        <th class="p-3.5">التاريخ</th>
                        <th class="p-3.5">إجراء</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($scans as $scan)
                        <tr class="hover:bg-slate-50">
                            <td class="p-3.5">
                                <p class="font-extrabold text-slate-800">{{ $scan->case_title }}</p>
                                <p class="text-xs text-slate-500">{{ $scan->user->name ?? 'مريض' }} ({{ $scan->user->medical_file_number ?? '' }})</p>
                            </td>
                            <td class="p-3.5 text-xs">
                                <span class="inline-block px-2.5 py-1 rounded-full font-bold {{ $scan->is_critical ? 'bg-red-100 text-red-700' : 'bg-[#E6F4F5] text-[#005F6A]' }}">
                                    {{ $scan->burn_degree_label }}
                                </span>
                                <p class="text-slate-400 mt-1">دقة الذكاء: {{ $scan->confidence_score }}%</p>
                            </td>
                            <td class="p-3.5 font-extrabold text-slate-700">~ {{ $scan->tbsa_percentage }}%</td>
                            <td class="p-3.5">
                                <div class="w-28 bg-slate-200 rounded-full h-2 mb-1">
                                    <div class="bg-[#005F6A] h-2 rounded-full" style="width: {{ $scan->healing_progress }}%"></div>
                                </div>
                                <span class="text-xs font-bold text-slate-600">{{ $scan->healing_progress }}%</span>
                            </td>
                            <td class="p-3.5 text-xs text-slate-500">{{ $scan->created_at->format('Y/m/d H:i') }}</td>
                            <td class="p-3.5 flex gap-2">
                                <a href="{{ route('admin.scans.show', $scan) }}" class="px-3 py-1.5 rounded-lg bg-[#005F6A] text-white text-xs font-bold">مراجعة</a>
                                <a href="{{ route('reports.scan', $scan) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold">تقرير PDF</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-8 text-center text-slate-400">لا توجد فحوصات مطابقة.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $scans->links() }}</div>
    </div>
@endsection
