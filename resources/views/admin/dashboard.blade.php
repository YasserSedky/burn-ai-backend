@extends('admin.layouts.app')

@section('title', 'الرئيسية والإحصائيات')
@section('heading', 'لوحة القيادة الطبية')
@section('subheading', 'نظرة شاملة على الفحوصات الذكية، الحالات الحرجة، والاستشارات الطبية')

@section('content')
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-bold text-slate-500">إجمالي المرضى المسجلين</p>
            <p class="text-3xl font-black text-[#00464E] mt-2">{{ $stats['total_patients'] }}</p>
            <p class="text-xs text-slate-400 mt-1">+ {{ $stats['guest_emergencies'] }} حالة دخول طوارئ سريع</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-bold text-slate-500">فحوصات الذكاء الاصطناعي</p>
            <p class="text-3xl font-black text-[#005F6A] mt-2">{{ $stats['total_scans'] }}</p>
            <p class="text-xs text-emerald-600 font-bold mt-1">متوسط التعافي: {{ $stats['avg_healing'] }}%</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-red-200 shadow-sm bg-red-50/30">
            <p class="text-xs font-bold text-red-700">حالات حرجة / تتطلب متابعة</p>
            <p class="text-3xl font-black text-[#A33026] mt-2">{{ $stats['critical_scans'] }}</p>
            <a href="{{ route('admin.scans.index', ['critical' => 1]) }}" class="text-xs text-red-700 font-bold underline mt-1 inline-block">عرض الحالات الحرجة ←</a>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-amber-200 shadow-sm">
            <p class="text-xs font-bold text-amber-700">استشارات قيد الانتظار</p>
            <p class="text-3xl font-black text-amber-600 mt-2">{{ $stats['pending_consultations'] }}</p>
            <a href="{{ route('admin.consultations.index', ['status' => 'pending']) }}" class="text-xs text-amber-700 font-bold underline mt-1 inline-block">الرد على الاستشارات ←</a>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <h3 class="font-extrabold text-slate-800 mb-4">حركة الفحوصات خلال آخر 7 أيام</h3>
            <canvas id="dailyScansChart" height="120"></canvas>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <h3 class="font-extrabold text-slate-800 mb-4">توزيع درجات الحروق</h3>
            <canvas id="degreeChart" height="220"></canvas>
        </div>
    </div>

    <!-- Recent Scans & Pending Consultations -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-extrabold text-slate-800">أحدث فحوصات الحروق</h3>
                <a href="{{ route('admin.scans.index') }}" class="text-xs font-bold text-[#005F6A]">عرض الكل</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentScans as $scan)
                    <a href="{{ route('admin.scans.show', $scan) }}" class="p-4 flex items-center justify-between hover:bg-slate-50 transition">
                        <div>
                            <p class="font-bold text-sm text-slate-800">{{ $scan->case_title }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $scan->user->name ?? 'مريض' }} • {{ $scan->burn_degree_label }}</p>
                        </div>
                        <div class="text-left">
                            <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-bold {{ $scan->is_critical ? 'bg-red-100 text-red-700' : 'bg-[#E6F4F5] text-[#005F6A]' }}">
                                {{ $scan->is_critical ? 'حرج' : $scan->healing_progress.'% تعافي' }}
                            </span>
                        </div>
                    </a>
                @empty
                    <p class="p-6 text-center text-sm text-slate-400">لا توجد فحوصات مسجلة بعد.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-extrabold text-slate-800">طلبات الاستشارة العاجلة</h3>
                <a href="{{ route('admin.consultations.index') }}" class="text-xs font-bold text-[#005F6A]">إدارة الاستشارات</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($pendingConsultations as $c)
                    <div class="p-4 space-y-1">
                        <div class="flex items-center justify-between">
                            <p class="font-bold text-sm text-slate-800">{{ $c->user->name ?? 'مريض' }}</p>
                            <span class="text-[11px] px-2 py-0.5 rounded-full font-bold {{ $c->urgency === 'critical' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $c->urgency === 'critical' ? 'عاجل جداً' : 'قيد المراجعة' }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-600 line-clamp-2">{{ $c->patient_notes }}</p>
                        <p class="text-[11px] text-slate-400">{{ $c->hospital->name ?? 'استشارة عامة' }}</p>
                    </div>
                @empty
                    <p class="p-6 text-center text-sm text-slate-400">لا توجد استشارات معلقة حالياً.</p>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        new Chart(document.getElementById('dailyScansChart'), {
            type: 'line',
            data: {
                labels: @json($dailyLabels),
                datasets: [{
                    label: 'عدد الفحوصات اليومية',
                    data: @json($dailyCounts),
                    borderColor: '#005F6A',
                    backgroundColor: 'rgba(0, 95, 106, 0.12)',
                    fill: true,
                    tension: 0.35
                }]
            },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });

        new Chart(document.getElementById('degreeChart'), {
            type: 'doughnut',
            data: {
                labels: ['درجة أولى', 'ثانية سطحية', 'ثانية عميقة', 'درجة ثالثة'],
                datasets: [{
                    data: [
                        {{ $degreeCounts['first'] }},
                        {{ $degreeCounts['second_superficial'] }},
                        {{ $degreeCounts['second_deep'] }},
                        {{ $degreeCounts['third'] }}
                    ],
                    backgroundColor: ['#10B981', '#0284C7', '#D97706', '#A33026']
                }]
            }
        });
    </script>
@endsection
