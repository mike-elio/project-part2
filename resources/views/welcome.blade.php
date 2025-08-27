{{-- resources/views/welcome.blade.php (بسيط جدًا) --}}
@extends('layouts.app')
@section('title','مرحبًا')

@section('content')
<div class="bg-white border rounded p-4">
  <h1 class="text-xl font-bold mb-2">مرحبًا بك</h1>
  <p class="text-sm text-slate-700 mb-4">
    هذا مشروع تجريبي بسيط لإدارة المهام والمنتجات.
  </p>

  <div class="space-y-2">
    <a href="{{ route('tasks.index') }}" class="underline">الذهاب إلى المهام</a><br>
    <a href="{{ route('products.index') }}" class="underline">الذهاب إلى المنتجات</a><br>
    <a href="{{ url('/about') }}" class="underline">حول المشروع</a>
  </div>
</div>
@endsection
