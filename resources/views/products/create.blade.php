{{-- resources/views/products/create.blade.php --}}
@extends('layout')
@section('title','منتج جديد')

@section('content')
<h1 class="h5 mb-3">إضافة منتج</h1>

@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
    </ul>
  </div>
@endif

<form method="POST" action="{{ route('products.store') }}" class="card p-3">
  @csrf
  <div class="mb-3">
    <label class="form-label">الاسم *</label>
    <input name="name" value="{{ old('name') }}" class="form-control" required>
  </div>
  <div class="row g-3">
    <div class="col-sm-6">
      <label class="form-label">السعر</label>
      <input name="price" value="{{ old('price') }}" class="form-control" type="number" step="0.01">
    </div>
    <div class="col-sm-6">
      <label class="form-label">المخزون</label>
      <input name="stock" value="{{ old('stock') }}" class="form-control" type="number">
    </div>
  </div>
  <div class="mb-3 mt-3">
    <label class="form-label">الوصف</label>
    <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
  </div>
  <div class="d-flex gap-2">
    <button class="btn btn-primary">حفظ</button>
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">إلغاء</a>
  </div>
</form>
@endsection
