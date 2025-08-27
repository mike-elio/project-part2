{{-- resources/views/tasks/edit.blade.php --}}
@extends('layouts.app')
@section('title','تعديل مهمة')

@section('content')
<h1 class="text-lg font-semibold mb-3">تعديل مهمة</h1>

@if ($errors->any())
  <div class="mb-3 rounded-lg border border-red-200 bg-red-50 p-3">
    <ul class="list-disc list-inside">
      @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
    </ul>
  </div>
@endif

<form method="POST" action="{{ route('tasks.update', $task) }}" class="space-y-4 bg-white p-4 rounded-xl shadow">
  @csrf @method('PUT')
  <div>
    <label class="block font-medium mb-1">العنوان *</label>
    <input name="title" value="{{ old('title', $task->title) }}" class="w-full px-3 py-2 rounded-lg border" required>
  </div>

  <div>
    <label class="block font-medium mb-1">الوصف</label>
    <textarea name="description" rows="4" class="w-full px-3 py-2 rounded-lg border">{{ old('description', $task->description) }}</textarea>
  </div>

  <div class="flex items-center gap-6">
    <label class="inline-flex items-center gap-2">
      <input type="checkbox" name="is_completed" value="1" {{ old('is_completed', $task->is_completed) ? 'checked' : '' }}>
      <span>منجز</span>
    </label>
    <div>
      <label class="block font-medium mb-1">تاريخ الاستحقاق</label>
      <input type="date" name="due_date" value="{{ old('due_date', optional($task->due_date)->format('Y-m-d')) }}" class="px-3 py-2 rounded-lg border">
    </div>
  </div>

  <div class="flex gap-2">
    <button class="px-4 py-2 rounded-lg bg-blue-600 text-white">تحديث</button>
    <a href="{{ route('tasks.index') }}" class="px-4 py-2 rounded-lg border">إلغاء</a>
  </div>
</form>
@endsection
