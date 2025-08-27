{{-- resources/views/tasks/index.blade.php --}}
@extends('layouts.app')
@section('title','قائمة المهام')

@section('content')
  <div class="bg-white rounded-xl p-4 shadow">
    <div class="flex items-center justify-between mb-3">
      <h1 class="text-lg font-semibold">قائمة المهام</h1>
      <a href="{{ route('tasks.create') }}" class="px-3 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
        + مهمة جديدة
      </a>
    </div>

    {{-- بحث بسيط (اختياري) --}}
    <form method="GET" action="{{ route('tasks.index') }}" class="flex items-center gap-2 mb-3">
      <input
        type="text"
        name="q"
        value="{{ request('q') }}"
        placeholder="ابحث بالعنوان أو الوصف..."
        class="flex-1 px-3 py-2 rounded-lg border"
      >
      <button class="px-3 py-2 rounded-lg bg-slate-800 text-white">بحث</button>
      @if(request('q'))
        <a href="{{ route('tasks.index') }}" class="px-3 py-2 rounded-lg border">مسح</a>
      @endif
    </form>

    {{-- الجدول --}}
    <div class="overflow-x-auto">
      <table class="min-w-full border-collapse text-sm">
        <thead class="bg-slate-100">
          <tr>
            <th class="text-right p-3">العنوان</th>
            <th class="text-right p-3">الاستحقاق</th>
            <th class="text-right p-3">الحالة</th>
            <th class="text-left p-3">إجراءات</th>
          </tr>
        </thead>
        <tbody>
          @forelse($tasks as $task)
            <tr class="border-t">
              <td class="p-3">
                {{-- بدون رابط لصفحة show --}}
                <div class="font-medium">{{ $task->title }}</div>
                @if($task->description)
                  <div class="text-slate-500 max-w-[40ch] truncate">{{ $task->description }}</div>
                @endif
              </td>
              <td class="p-3">
                {{ optional($task->due_date)->format('Y-m-d') ?? '—' }}
              </td>
              <td class="p-3">
                @if($task->is_completed)
                  <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">منجز</span>
                @else
                  <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">معلّق</span>
                @endif
              </td>
              <td class="p-3 text-left space-x-2 space-x-reverse">
                <a href="{{ route('tasks.edit', $task) }}" class="px-3 py-1 rounded-lg border">تعديل</a>
                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline"
                      onsubmit="return confirm('حذف هذه المهمة؟')">
                  @csrf
                  @method('DELETE')
                  <button class="px-3 py-1 rounded-lg bg-red-600 text-white">حذف</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="p-6 text-center text-slate-500">لا يوجد مهام</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- ترقيم الصفحات (يعمل فقط لو $tasks Paginator) --}}
    @if(method_exists($tasks, 'links'))
      <div class="mt-4">{{ $tasks->links() }}</div>
    @endif
  </div>
@endsection
