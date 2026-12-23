<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة التحكم') — علاج الحروق الذكي (Burn AI)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #F7FAFA; color: #0F172A; }
        .teal-gradient { background: linear-gradient(135deg, #00464E 0%, #005F6A 60%, #0A7582 100%); }
    </style>
</head>
<body class="min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-72 bg-white border-l border-slate-200 hidden lg:flex flex-col justify-between shrink-0">
        <div>
            <div class="p-6 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl teal-gradient text-white flex items-center justify-center font-black text-lg shadow-md">
                        +
                    </div>
                    <div>
                        <h1 class="font-black text-lg text-[#00464E] leading-tight">علاج الحروق الذكي</h1>
                        <p class="text-xs text-slate-500 font-semibold">لوحة الإدارة الطبية • Burn AI</p>
                    </div>
                </div>
            </div>

            <nav class="p-4 space-y-1.5 text-sm font-bold">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#E6F4F5] text-[#00464E]' : 'text-slate-600 hover:bg-slate-50' }}">
                    <span>الرئيسية والإحصائيات</span>
                    <span class="text-xs">📊</span>
                </a>
                <a href="{{ route('admin.scans.index') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.scans.*') ? 'bg-[#E6F4F5] text-[#00464E]' : 'text-slate-600 hover:bg-slate-50' }}">
                    <span>فحوصات الحروق والذكاء</span>
                    <span class="text-xs">🩺</span>
                </a>
                <a href="{{ route('admin.consultations.index') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.consultations.*') ? 'bg-[#E6F4F5] text-[#00464E]' : 'text-slate-600 hover:bg-slate-50' }}">
                    <span>الاستشارات الطبية</span>
                    <span class="text-xs">💬</span>
                </a>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center justify-between px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.users.*') ? 'bg-[#E6F4F5] text-[#00464E]' : 'text-slate-600 hover:bg-slate-50' }}">
                        <span>المرضى والأطباء</span>
                        <span class="text-xs">👥</span>
                    </a>
                    <a href="{{ route('admin.guides.index') }}"
                       class="flex items-center justify-between px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.guides.*') ? 'bg-[#E6F4F5] text-[#00464E]' : 'text-slate-600 hover:bg-slate-50' }}">
                        <span>دليل الإسعافات الأولية</span>
                        <span class="text-xs">📘</span>
                    </a>
                    <a href="{{ route('admin.hospitals.index') }}"
                       class="flex items-center justify-between px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.hospitals.*') ? 'bg-[#E6F4F5] text-[#00464E]' : 'text-slate-600 hover:bg-slate-50' }}">
                        <span>المستشفيات والمراكز</span>
                        <span class="text-xs">🏥</span>
                    </a>
                    <a href="{{ route('admin.notifications.index') }}"
                       class="flex items-center justify-between px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.notifications.*') ? 'bg-[#E6F4F5] text-[#00464E]' : 'text-slate-600 hover:bg-slate-50' }}">
                        <span>إرسال التنبيهات</span>
                        <span class="text-xs">🔔</span>
                    </a>
                @endif
            </nav>
        </div>

        <div class="p-4 border-t border-slate-100 space-y-3">
            <div class="bg-red-50 border border-red-100 rounded-xl p-3 text-xs text-red-800">
                <p class="font-extrabold">طوارئ الإسعاف: 123</p>
                <p class="text-[11px] text-red-600 mt-0.5">مستشفى أهل مصر: 16863</p>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-red-50 hover:text-red-700 text-slate-700 font-bold text-sm transition">
                    تسجيل الخروج
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Header -->
        <header class="bg-white border-b border-slate-200 px-6 py-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-black text-[#00464E]">@yield('heading', 'لوحة التحكم')</h2>
                <p class="text-xs text-slate-500">@yield('subheading', 'إدارة منظومة علاج الحروق الذكي ومتابعة الحالات')</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="lg:hidden flex gap-2 flex-wrap text-xs font-bold">
                    <a href="{{ route('admin.dashboard') }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100">الرئيسية</a>
                    <a href="{{ route('admin.scans.index') }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100">الفحوصات</a>
                    <a href="{{ route('admin.consultations.index') }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100">الاستشارات</a>
                    <a href="{{ route('admin.users.index') }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100">المستخدمون</a>
                </div>
                <div class="text-left">
                    <p class="text-sm font-extrabold text-slate-800">{{ auth()->user()->name }}</p>
                    <span class="inline-block text-[11px] px-2 py-0.5 rounded-full bg-[#E6F4F5] text-[#005F6A] font-bold">
                        {{ auth()->user()->role === 'admin' ? 'مدير النظام' : 'طبيب استشاري' }}
                    </span>
                </div>
            </div>
        </header>

        <main class="p-6 flex-1 space-y-6">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-bold">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm font-bold space-y-1">
                    @foreach($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
