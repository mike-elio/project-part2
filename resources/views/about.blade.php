{{-- resources/views/about.blade.php (يرث Tailwind layout) --}}
@extends('layouts.app')
@section('title','حول')

@section('content')
<div class="bg-white rounded-xl p-6 shadow">
  <h1 class="text-xl font-semibold mb-2">حول المشروع</h1>
  <p class="text-slate-600">صفحة تعريف بسيطة بالمشروع.</p>
  <a href="{{ url('/') }}" class="mt-3 inline-block text-blue-700 hover:underline">عودة للرئيسية</a>
</div>
@endsection
