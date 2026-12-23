@extends('admin.layouts.app')

@section('title', 'المستشفيات والمراكز')
@section('heading', 'شبكة مستشفيات الحروق المعتمدة')
@section('subheading', 'إدارة المراكز المتخصصة وبنوك الأنسجة وأرقام الطوارئ')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-right">
                    <thead class="bg-slate-50 text-slate-600 font-bold text-xs">
                        <tr>
                            <th class="p-3.5">المستشفى / المركز</th>
                            <th class="p-3.5">المحافظة والعنوان</th>
                            <th class="p-3.5">الهاتف / الخط الساخن</th>
                            <th class="p-3.5">المميزات</th>
                            <th class="p-3.5">حذف</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($hospitals as $h)
                            <tr>
                                <td class="p-3.5 font-extrabold text-slate-800">{{ $h->name }}</td>
                                <td class="p-3.5 text-xs text-slate-600">{{ $h->governorate }} — {{ $h->address }}</td>
                                <td class="p-3.5 text-xs font-bold">
                                    <p>{{ $h->hotline ? 'الساخن: '.$h->hotline : '' }}</p>
                                    <p class="text-slate-500">{{ $h->phone }}</p>
                                </td>
                                <td class="p-3.5 text-xs">
                                    @if($h->has_tissue_bank)
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold">بنك أنسجة</span>
                                    @endif
                                    @if($h->is_24_7)
                                        <span class="px-2 py-0.5 rounded-full bg-sky-50 text-sky-700 font-bold">24/7</span>
                                    @endif
                                </td>
                                <td class="p-3.5">
                                    <form action="{{ route('admin.hospitals.destroy', $h) }}" method="POST" onsubmit="return confirm('حذف المستشفى؟')">
                                        @csrf @method('DELETE')
                                        <button class="text-xs px-3 py-1 rounded-lg bg-red-50 text-red-700 font-bold">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 h-fit">
            <h3 class="font-extrabold text-[#00464E] mb-4">إضافة مستشفى / وحدة حروق</h3>
            <form action="{{ route('admin.hospitals.store') }}" method="POST" class="space-y-3 text-sm">
                @csrf
                <input type="text" name="name" required placeholder="اسم المستشفى أو المركز" class="w-full px-3 py-2.5 rounded-xl border border-slate-200">
                <input type="text" name="governorate" required placeholder="المحافظة (مثال: القاهرة)" class="w-full px-3 py-2.5 rounded-xl border border-slate-200">
                <input type="text" name="address" required placeholder="العنوان التفصيلي" class="w-full px-3 py-2.5 rounded-xl border border-slate-200">
                <div class="grid grid-cols-2 gap-2">
                    <input type="text" name="phone" placeholder="رقم الهاتف" class="px-3 py-2.5 rounded-xl border border-slate-200">
                    <input type="text" name="hotline" placeholder="الخط الساخن" class="px-3 py-2.5 rounded-xl border border-slate-200">
                </div>
                <select name="type" class="w-full px-3 py-2.5 rounded-xl border border-slate-200">
                    <option value="specialized_burn_center">مركز حروق متخصص</option>
                    <option value="university_hospital">مستشفى جامعي</option>
                    <option value="general_er">طوارئ عامة</option>
                </select>
                <div class="flex gap-4 text-xs font-bold">
                    <label class="flex items-center gap-1.5"><input type="checkbox" name="has_tissue_bank" value="1"> بنك أنسجة</label>
                    <label class="flex items-center gap-1.5"><input type="checkbox" name="is_24_7" value="1" checked> يعمل 24/7</label>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#005F6A] text-white font-bold">إضافة المستشفى</button>
            </form>
        </div>
    </div>
@endsection
