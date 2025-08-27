{{-- resources/views/home.blade.php (يرث Tailwind layout) --}}
@extends('layouts.app')
@section('title','الرئيسية')

@section('content')
<div class="bg-white rounded-xl p-6 shadow">
  <h1 class="text-xl font-semibold mb-2">مرحبًا بك 👋</h1>
  <p class="text-slate-600">هذه الصفحة الرئيسية لمشروعي الأول بـ Laravel.</p>
  <a href="{{ url('/about') }}" class="mt-3 inline-block text-blue-700 hover:underline">اذهب إلى صفحة "حول"</a>
</div>
@endsection
