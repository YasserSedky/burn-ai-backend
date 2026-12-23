<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>التقرير الطبي #{{ str_pad($scan->id, 5, '0', STR_PAD_LEFT) }} — Burn AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Cairo', sans-serif; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body class="bg-slate-100 p-6">
    <div class="max-w-3xl mx-auto bg-white rounded-3xl shadow-lg border border-slate-200 p-8 space-y-6">
        <div class="flex items-center justify-between border-b border-slate-200 pb-5">
            <div>
                <h1 class="text-2xl font-black text-[#00464E]">التقرير السريري لتقييم الحروق (Burn AI)</h1>
                <p class="text-xs text-slate-500 mt-1">رمز التقرير: RPT-{{ str_pad($scan->id, 5, '0', STR_PAD_LEFT) }} • تاريخ الإصدار: {{ $scan->created_at->format('Y/m/d H:i') }}</p>
            </div>
            <button onclick="window.print()" class="no-print px-4 py-2 rounded-xl bg-[#005F6A] text-white text-sm font-bold">
                طباعة / حفظ PDF
            </button>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 bg-slate-50 p-4 rounded-2xl text-sm">
            <div><span class="text-xs text-slate-500 block">اسم المريض</span><strong>{{ $scan->user->name ?? '—' }}</strong></div>
            <div><span class="text-xs text-slate-500 block">رقم الملف</span><strong>{{ $scan->user->medical_file_number ?? '—' }}</strong></div>
            <div><span class="text-xs text-slate-500 block">فصيلة الدم</span><strong>{{ $scan->user->blood_type ?? '—' }}</strong></div>
            <div><span class="text-xs text-slate-500 block">المدينة</span><strong>{{ $scan->user->city ?? '—' }}</strong></div>
        </div>

        <div class="space-y-3">
            <h2 class="font-extrabold text-lg text-[#00464E]">{{ $scan->case_title }}</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                <div class="p-3 rounded-xl border border-slate-200"><span class="text-xs text-slate-500 block">التصنيف</span><strong class="text-sm text-[#005F6A]">{{ $scan->burn_degree_label }}</strong></div>
                <div class="p-3 rounded-xl border border-slate-200"><span class="text-xs text-slate-500 block">العمق المقدر</span><strong class="text-sm">{{ $scan->estimated_depth }}</strong></div>
                <div class="p-3 rounded-xl border border-slate-200"><span class="text-xs text-slate-500 block">المساحة TBSA</span><strong class="text-sm">~ {{ $scan->tbsa_percentage }}%</strong></div>
                <div class="p-3 rounded-xl border border-slate-200"><span class="text-xs text-slate-500 block">نسبة التعافي</span><strong class="text-sm text-emerald-700">{{ $scan->healing_progress }}%</strong></div>
            </div>
            <p class="text-sm text-slate-700 leading-relaxed">{{ $scan->ai_summary }}</p>
            @if($scan->doctor_notes)
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-900">
                    <strong>ملاحظات الطبيب المراجع ({{ $scan->reviewer->name ?? 'استشاري' }}):</strong>
                    <p class="mt-1">{{ $scan->doctor_notes }}</p>
                </div>
            @endif
        </div>

        <div class="space-y-2">
            <h3 class="font-extrabold text-base text-slate-800">خطة الإسعاف والعناية المعتمدة</h3>
            @foreach($scan->first_aid_steps ?? [] as $step)
                <div class="p-3 rounded-xl bg-slate-50 text-sm">
                    <strong>{{ $step['step'] ?? '' }}. {{ $step['title'] ?? '' }}</strong> {{ $step['desc'] ?? '' }}
                </div>
            @endforeach
        </div>

        <div class="pt-4 border-t border-slate-200 text-xs text-slate-500 flex justify-between">
            <span>طوارئ الإسعاف المصري: 123 • مستشفى أهل مصر: 16863</span>
            <span>منظومة علاج الحروق الذكي</span>
        </div>
    </div>
</body>
</html>
