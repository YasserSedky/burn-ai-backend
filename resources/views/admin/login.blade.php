<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل دخول الإدارة — علاج الحروق الذكي</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Cairo', sans-serif; background: linear-gradient(135deg, #F7FAFA 0%, #E6F4F5 100%); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-slate-200 p-8">
        <div class="text-center mb-6">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-[#005F6A] text-white flex items-center justify-center text-3xl font-black shadow-lg mb-4">
                +
            </div>
            <h1 class="text-2xl font-black text-[#00464E]">علاج الحروق الذكي</h1>
            <p class="text-sm text-slate-500 mt-1 font-semibold">بوابة الإدارة والطاقم الطبي (Burn AI Admin)</p>
        </div>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm font-bold">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1.5">البريد الإلكتروني</label>
                <input type="email" name="email" value="{{ old('email', 'admin@burnai.eg') }}" required
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#005F6A] text-left"
                       dir="ltr" placeholder="admin@burnai.eg">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1.5">كلمة المرور</label>
                <input type="password" name="password" required
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#005F6A] text-left"
                       dir="ltr" placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between text-xs text-slate-600">
                <label class="flex items-center gap-2 cursor-pointer font-semibold">
                    <input type="checkbox" name="remember" class="rounded text-[#005F6A]">
                    <span>تذكرني</span>
                </label>
                <span class="text-[#005F6A] font-bold">منظومة محمية طبياً</span>
            </div>

            <button type="submit"
                    class="w-full py-3.5 rounded-xl bg-[#005F6A] hover:bg-[#00464E] text-white font-extrabold text-base transition shadow-md">
                دخول إلى لوحة التحكم
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100 text-center text-xs text-slate-500">
            <p class="font-semibold">منظومة الإسعاف المعتمدة 123 • مستشفى أهل مصر 16863</p>
        </div>
    </div>
</body>
</html>
