{{-- resources/views/layouts/app.blade.php  (Tailwind - للمهام) --}}
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title','مهامي')</title>
  <!-- Tailwind عبر الـ CDN (موجود عندك) -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
  <nav class="bg-white/90 border-b">
    <div class="max-w-5xl mx-auto px-4 h-14 flex items-center justify-between">
      <a href="{{ route('tasks.index') }}" class="font-semibold">Mini Task Manager</a>
      <div class="flex items-center gap-3 text-sm">
        <a href="{{ route('tasks.index') }}" class="text-slate-700 hover:underline">المهام</a>
        <a href="{{ route('products.index') }}" class="text-slate-700 hover:underline">Mini Market</a>
        <a href="{{ route('tasks.create') }}" class="px-3 py-1.5 rounded-lg bg-blue-600 text-white hover:bg-blue-700">مهمة جديدة</a>
      </div>
    </div>
  </nav>

  <main class="max-w-5xl mx-auto px-4 py-4">
    @if(session('success'))
      <div class="mb-4 rounded-lg border border-green-200 bg-green-50 p-3">
        {{ session('success') }}
      </div>
    @endif

    @yield('content')
  </main>
</body>
</html>
