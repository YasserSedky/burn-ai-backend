@extends('admin.layouts.app')

@section('title', 'دليل الإسعافات الأولية')
@section('heading', 'إدارة دليل الإسعافات الأولية التفاعلي')
@section('subheading', 'تحديث البروتوكولات الطبية التي تظهر للمستخدمين داخل تطبيق الموبايل')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-4">
            @foreach($guides as $guide)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <form action="{{ route('admin.guides.update', $guide) }}" method="POST" class="space-y-3 text-sm">
                        @csrf @method('PUT')
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full" style="background: {{ $guide->color_hex }}"></span>
                                <h3 class="font-extrabold text-base text-slate-800">{{ $guide->title }}</h3>
                            </div>
                            <label class="flex items-center gap-2 text-xs font-bold">
                                <input type="checkbox" name="is_published" value="1" @checked($guide->is_published)>
                                <span>منشور في التطبيق</span>
                            </label>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" name="title" value="{{ $guide->title }}" class="px-3 py-2 rounded-xl border border-slate-200 font-bold">
                            <input type="text" name="burn_type" value="{{ $guide->burn_type }}" class="px-3 py-2 rounded-xl border border-slate-200">
                        </div>
                        <input type="text" name="short_description" value="{{ $guide->short_description }}" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1">الخطوات (كل خطوة في سطر بصيغة العنوان: الوصف)</label>
                            <textarea name="steps_text" rows="3" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">@foreach($guide->steps ?? [] as $s){{ ($s['title'] ?? '').' '.($s['desc'] ?? '') }}
@endforeach</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1">محظورات (كل تحذير في سطر)</label>
                            <textarea name="do_not_text" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">{{ implode("\n", $guide->do_not_list ?? []) }}</textarea>
                        </div>
                        <div class="flex justify-between items-center">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-[#005F6A] text-white text-xs font-bold">حفظ التعديلات</button>
                    </form>
                            <form action="{{ route('admin.guides.destroy', $guide) }}" method="POST" onsubmit="return confirm('حذف هذا الدليل؟')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-2 rounded-xl bg-red-50 text-red-700 text-xs font-bold">حذف</button>
                            </form>
                        </div>
                </div>
            @endforeach
        </div>

        <!-- Add Guide Form -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 h-fit">
            <h3 class="font-extrabold text-[#00464E] mb-4">إضافة بروتوكول إسعافات جديد</h3>
            <form action="{{ route('admin.guides.store') }}" method="POST" class="space-y-3 text-sm">
                @csrf
                <input type="text" name="title" required placeholder="عنوان الدليل (مثال: حروق البخار)" class="w-full px-3 py-2.5 rounded-xl border border-slate-200">
                <input type="text" name="burn_type" required placeholder="نوع الحرق" class="w-full px-3 py-2.5 rounded-xl border border-slate-200">
                <textarea name="short_description" rows="2" required placeholder="وصف مختصر" class="w-full px-3 py-2.5 rounded-xl border border-slate-200"></textarea>
                <textarea name="steps_text" rows="4" required placeholder="الخطوات (كل خطوة في سطر)&#10;تبريد فاتر: ضع ماءً جارياً لمدة 15 دقيقة" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs"></textarea>
                <textarea name="do_not_text" rows="2" placeholder="التحذيرات والمحظورات (كل تحذير في سطر)" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs"></textarea>
                <input type="text" name="emergency_threshold" placeholder="متى تتصل بالإسعاف 123؟" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#005F6A] text-white font-bold">إضافة الدليل</button>
            </form>
        </div>
    </div>
@endsection
